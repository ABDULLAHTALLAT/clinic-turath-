<?php

namespace App\Http\Controllers;

use App\Models\{ClinicNotification, Doctor, Patient, Prescription};
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $r)
    {
        $prescriptions = Prescription::with(['patient:id,name,code', 'doctor:id,name'])->withCount('items')
            ->when($r->q, fn ($q, $s) => $q->whereHas('patient', fn ($p) => $p->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%")))
            ->when($r->doctor_id, fn ($q, $d) => $q->where('doctor_id', $d))
            ->latest('date')->latest('id')->paginate(12)->withQueryString();
        $doctors = Doctor::orderBy('name')->pluck('name', 'id');

        return view('prescriptions.index', compact('prescriptions', 'doctors'));
    }

    public function create(Request $r)
    {
        $p = new Prescription(['date' => today()->toDateString(), 'patient_id' => $r->patient_id, 'medical_record_id' => $r->record_id]);

        return view('prescriptions.form', ['prescription' => $p, 'rows' => collect([[]])] + $this->lists());
    }

    public function store(Request $r)
    {
        [$data, $items] = $this->validated($r);
        $p = Prescription::create($data);
        $p->items()->createMany($items);
        ClinicNotification::send(t('وصفة طبية جديدة'), t('تم إصدار وصفة للمريض ').$p->patient->name, 'info', route('prescriptions.show', $p));

        return redirect()->route('prescriptions.show', $p)->with('success', t('تم حفظ الوصفة الطبية'));
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['patient', 'doctor', 'items']);

        return view('prescriptions.show', compact('prescription'));
    }

    public function edit(Prescription $prescription)
    {
        $rows = $prescription->items->map->only(['medicine', 'dosage', 'frequency', 'duration', 'instructions']);

        return view('prescriptions.form', compact('prescription', 'rows') + $this->lists());
    }

    public function update(Request $r, Prescription $prescription)
    {
        [$data, $items] = $this->validated($r);
        $prescription->update($data);
        $prescription->items()->delete();
        $prescription->items()->createMany($items);

        return redirect()->route('prescriptions.show', $prescription)->with('success', t('تم تحديث الوصفة'));
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();

        return redirect()->route('prescriptions.index')->with('success', t('تم حذف الوصفة'));
    }

    private function lists(): array
    {
        return [
            'patients' => Patient::orderBy('name')->get(['id', 'name', 'code'])->mapWithKeys(fn ($p) => [$p->id => "{$p->name} ({$p->code})"]),
            'doctors' => Doctor::where('active', true)->orderBy('name')->pluck('name', 'id'),
        ];
    }

    private function validated(Request $r): array
    {
        $d = $r->validate([
            'patient_id' => ['required', \Illuminate\Validation\Rule::exists('patients', 'id')->where('clinic_id', clinic_id())],
            'doctor_id' => ['required', \Illuminate\Validation\Rule::exists('doctors', 'id')->where('clinic_id', clinic_id())],
            'medical_record_id' => ['nullable', \Illuminate\Validation\Rule::exists('medical_records', 'id')->where('clinic_id', clinic_id())],
            'date' => 'required|date',
            'diagnosis' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.medicine' => 'nullable|string|max:150',
            'items.*.dosage' => 'nullable|string|max:100',
            'items.*.frequency' => 'nullable|string|max:100',
            'items.*.duration' => 'nullable|string|max:100',
            'items.*.instructions' => 'nullable|string|max:255',
        ]);
        $items = collect($d['items'])->filter(fn ($i) => filled($i['medicine'] ?? null))->values()->all();
        if (! $items) {
            throw \Illuminate\Validation\ValidationException::withMessages(['items' => t('أضف دواء واحد على الأقل')]);
        }
        unset($d['items']);

        return [$d, $items];
    }
}
