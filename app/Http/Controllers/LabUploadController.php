<?php

namespace App\Http\Controllers;

use App\Models\{ClinicNotification, Lab, Patient, PatientFile};
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * صفحة المعمل: رفع فقط، ولا تعرض أي بيانات عن المرضى.
 * تعمل من المتصفح، ومن أي نظام معمل بطلب POST (multipart) على نفس الرابط.
 */
class LabUploadController extends Controller
{
    private function lab(string $token): Lab
    {
        $lab = Lab::withoutGlobalScope('clinic')->where('token', $token)->where('active', true)->firstOrFail();
        app()->instance('clinic.id', (int) $lab->clinic_id);
        apply_country();

        return $lab;
    }

    public function show(string $token)
    {
        return view('labs.upload', ['lab' => $this->lab($token), 'token' => $token]);
    }

    public function store(Request $r, string $token)
    {
        $lab = $this->lab($token);
        $r->validate(PatientFile::RULES + ['phone' => 'required|string|max:30', 'name' => 'nullable|string|max:150']);
        $patient = $this->match((string) $r->input('phone'), trim((string) $r->input('name')));

        PatientFile::storeFor($patient, $r->file('files'), $r->input('kind'), null, $lab->id);
        ClinicNotification::send(t('نتيجة جديدة من معمل'), $lab->name.' — '.$patient->name, 'info', route('patients.papers', $patient));

        $done = t('تم استلام النتيجة وإضافتها لملف المريض.');

        return $r->wantsJson() ? response()->json(['message' => $done]) : back()->with('success', $done);
    }

    /** يطابق المريض بآخر 9 أرقام من الموبايل، وبالاسم إن تكرر الرقم. */
    private function match(string $phone, string $name): Patient
    {
        $tail = fn (?string $p) => substr(wa_number($p), -9);
        $wanted = $tail($phone);
        $found = strlen($wanted) < 8 ? collect() : Patient::whereNotNull('phone')->get()->filter(fn ($p) => $tail($p->phone) === $wanted);

        if ($found->count() > 1 && $name !== '') {
            $found = $found->filter(fn ($p) => mb_stripos($p->name, $name) !== false);
        }
        if ($found->count() !== 1) {
            throw ValidationException::withMessages(['phone' => $found->isEmpty()
                ? t('لا يوجد مريض بهذا الرقم، راجع الرقم مع العيادة.')
                : t('الرقم مسجل لأكثر من مريض، اكتب اسم المريض.')]);
        }

        return $found->first();
    }
}
