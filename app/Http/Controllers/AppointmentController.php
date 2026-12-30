<?php

namespace App\Http\Controllers;

use App\Models\{Appointment, ClinicNotification, Doctor, Patient};
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function index(Request $r)
    {
        $today = today()->toDateString();
        $scope = $r->get('scope', $r->date ? 'all' : 'today');

        $appointments = Appointment::with(['patient:id,name,code,phone', 'doctor:id,name', 'invoice:id,appointment_id'])
            ->when($scope === 'today', fn ($q) => $q->where('date', $today))
            ->when($scope === 'upcoming', fn ($q) => $q->where('date', '>=', $today)->whereIn('status', ['pending', 'confirmed', 'waiting']))
            ->when($r->date, fn ($q, $d) => $q->where('date', $d))
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->when($r->doctor_id, fn ($q, $d) => $q->where('doctor_id', $d))
            ->when($r->q, fn ($q, $s) => $q->whereHas('patient', fn ($p) => $p->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")))
            ->orderBy('date', $scope === 'upcoming' ? 'asc' : 'desc')->orderBy('time')
            ->paginate(15)->withQueryString();

        $doctors = Doctor::orderBy('name')->pluck('name', 'id');

        return view('appointments.index', compact('appointments', 'doctors', 'scope'));
    }

    public function create(Request $r)
    {
        $a = new Appointment(['date' => $r->date ?: today()->toDateString(), 'status' => 'confirmed', 'type' => t('كشف'), 'patient_id' => $r->patient_id]);

        return view('appointments.form', ['appointment' => $a] + $this->lists());
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);
        $a = Appointment::create($data);
        $a->load('patient:id,name');
        ClinicNotification::send(t('موعد جديد'), t('تم حجز موعد للمريض :name يوم :date الساعة :time', ['name' => $a->patient->name, 'date' => fdate($a->date), 'time' => ftime($a->time)]), 'success', route('appointments.index', ['date' => $a->date]));

        return redirect()->route('appointments.index', ['scope' => 'all'])->with('success', t('تم حجز الموعد بنجاح'));
    }

    public function edit(Appointment $appointment)
    {
        return view('appointments.form', compact('appointment') + $this->lists());
    }

    public function update(Request $r, Appointment $appointment)
    {
        $data = $this->validated($r, $appointment);
        $data['time'] = substr($data['time'], 0, 5);
        $appointment->update($data);

        return redirect()->route('appointments.index', ['scope' => 'all'])->with('success', t('تم تحديث الموعد'));
    }

    public function status(Request $r, Appointment $appointment)
    {
        $r->validate(['status' => 'required|in:'.implode(',', array_keys(config('clinic.status')))]);
        $appointment->update(['status' => $r->status]);

        if ($r->status === 'cancelled') {
            ClinicNotification::send(t('تم إلغاء حجز'), t('تم إلغاء موعد المريض ').$appointment->patient->name, 'danger', route('appointments.index'));
        }

        return back()->with('success', t('تم تغيير حالة الموعد'));
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return back()->with('success', t('تم حذف الموعد'));
    }

    private function lists(): array
    {
        return [
            'patients' => Patient::orderBy('name')->get(['id', 'name', 'code'])->mapWithKeys(fn ($p) => [$p->id => "{$p->name} ({$p->code})"]),
            'doctors' => Doctor::where('active', true)->orderBy('name')->pluck('name', 'id'),
        ];
    }

    private function validated(Request $r, ?Appointment $current = null): array
    {
        $d = $r->validate([
            'patient_id' => ['required', \Illuminate\Validation\Rule::exists('patients', 'id')->where('clinic_id', clinic_id())],
            'doctor_id' => ['required', \Illuminate\Validation\Rule::exists('doctors', 'id')->where('clinic_id', clinic_id())],
            'date' => 'required|date',
            'time' => 'required',
            'type' => 'required|string|max:50',
            'status' => 'required|in:'.implode(',', array_keys(config('clinic.status'))),
            'fee' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $busy = Appointment::where('doctor_id', $d['doctor_id'])->where('date', $d['date'])->where('time', $d['time'])
            ->whereNotIn('status', ['cancelled', 'no_show'])->when($current, fn ($q) => $q->where('id', '!=', $current->id))->exists();
        if ($busy) {
            throw ValidationException::withMessages(['time' => t('هذا الطبيب لديه موعد آخر في نفس الوقت')]);
        }

        $d['fee'] = $d['fee'] ?? Doctor::find($d['doctor_id'])->fee;

        return $d;
    }
}
