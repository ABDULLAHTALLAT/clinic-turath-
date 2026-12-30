<?php

namespace App\Http\Controllers;

use App\Models\{Doctor, MedicalRecord, Patient};
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Request $r)
    {
        $records = MedicalRecord::with(['patient:id,name,code', 'doctor:id,name'])
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('diagnosis', 'like', "%$s%")->orWhereHas('patient', fn ($p) => $p->where('name', 'like', "%$s%"))))
            ->latest('visit_date')->latest('id')->paginate(12)->withQueryString();

        return view('records.index', compact('records'));
    }

    public function create(Request $r)
    {
        $m = new MedicalRecord(['visit_date' => today()->toDateString(), 'patient_id' => $r->patient_id]);

        return view('records.form', ['record' => $m] + $this->lists());
    }

    public function store(Request $r)
    {
        $m = MedicalRecord::create($this->validated($r));

        return redirect()->route('records.show', $m)->with('success', t('تم حفظ التقرير الطبي'));
    }

    public function show(MedicalRecord $record)
    {
        $record->load(['patient', 'doctor', 'prescriptions' => fn ($q) => $q->withCount('items')]);

        return view('records.show', compact('record'));
    }

    public function edit(MedicalRecord $record)
    {
        return view('records.form', compact('record') + $this->lists());
    }

    public function update(Request $r, MedicalRecord $record)
    {
        $record->update($this->validated($r));

        return redirect()->route('records.show', $record)->with('success', t('تم تحديث التقرير'));
    }

    public function destroy(MedicalRecord $record)
    {
        $record->delete();

        return redirect()->route('records.index')->with('success', t('تم حذف التقرير'));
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
        return $r->validate([
            'patient_id' => ['required', \Illuminate\Validation\Rule::exists('patients', 'id')->where('clinic_id', clinic_id())],
            'doctor_id' => ['required', \Illuminate\Validation\Rule::exists('doctors', 'id')->where('clinic_id', clinic_id())],
            'visit_date' => 'required|date',
            'complaint' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'notes' => 'nullable|string',
            'blood_pressure' => 'nullable|string|max:20',
            'heart_rate' => 'nullable|string|max:20',
            'temperature' => 'nullable|string|max:20',
            'weight' => 'nullable|string|max:20',
            'height' => 'nullable|string|max:20',
            'next_visit' => 'nullable|date',
        ]);
    }
}
