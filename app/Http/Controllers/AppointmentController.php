<?php

namespace App\Http\Controllers;

use App\Models\{Appointment, ClinicNotification, Doctor, Patient};
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    /** تقويم شهري، وتحته حجوزات اليوم المختار مقسمة: سابقة، قادمة، ملغاة. */
    public function index(Request $r)
    {
        $date = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string) $r->date, $p) && checkdate((int) $p[2], (int) $p[3], (int) $p[1]) ? $r->date : today()->toDateString();
        $month = \Carbon\Carbon::parse($date)->startOfMonth();
        $search = trim((string) $r->q);
        $base = fn () => Appointment::query()->when($r->doctor_id, fn ($q, $d) => $q->where('doctor_id', $d));

        $days = $base()->whereDate('date', '>=', $month->toDateString())->whereDate('date', '<=', $month->copy()->endOfMonth()->toDateString())
            ->get(['id', 'date', 'status'])->groupBy(fn ($a) => substr((string) $a->date, 0, 10));

        $all = $base()->with(['patient:id,name,code,phone', 'doctor:id,name', 'invoice:id,appointment_id'])
            ->when($search !== '', fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('name', 'like', "%$search%")->orWhere('phone', 'like', "%$search%"))->latest('date')->limit(100),
                fn ($q) => $q->whereDate('date', $date))
            ->orderBy('time')->get();

        $now = now()->format('Y-m-d H:i');
        $groups = $all->groupBy(fn ($a) => match (true) {
            $a->status === 'cancelled' => 'cancelled',
            substr((string) $a->date, 0, 10).' '.substr((string) $a->time, 0, 5) < $now => 'past',
            default => 'upcoming',
        });
        $show = in_array($r->show, ['past', 'upcoming', 'cancelled'], true) ? $r->show : null;
        $appointments = $show ? $groups->get($show, collect()) : $all;
        $doctors = Doctor::orderBy('name')->pluck('name', 'id');

        return view('appointments.index', compact('appointments', 'all', 'groups', 'show', 'days', 'date', 'month', 'search', 'doctors'));
    }

    public function slots(Request $r)
    {
        $date = $r->validate(['date' => 'required|date_format:Y-m-d'])['date'];

        return response()->json(['slots' => \App\Support\Booking::slots($date)]);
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

        return redirect()->route('appointments.index', ['date' => substr((string) $a->date, 0, 10)])->with('success', t('تم حجز الموعد بنجاح'));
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

        return redirect()->route('appointments.index', ['date' => substr((string) $appointment->date, 0, 10)])->with('success', t('تم تحديث الموعد'));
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
            // موعد جديد أو تغيير تاريخه: من اليوم حتى نهاية الشهرين القادمين
            'date' => ['required', 'date', ...($current && substr((string) $current->date, 0, 10) === $r->date ? [] : ['after_or_equal:today', 'before_or_equal:'.\App\Support\Booking::lastDay()->toDateString()])],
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
