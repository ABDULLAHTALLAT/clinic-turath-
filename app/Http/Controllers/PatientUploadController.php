<?php

namespace App\Http\Controllers;

use App\Models\{ClinicNotification, Patient, PatientFile};
use Illuminate\Http\Request;

class PatientUploadController extends Controller
{
    /** الرابط يسمح بالرفع فقط، ولا يعرض أي ملفات أو بيانات طبية. */
    private function patient(string $token): Patient
    {
        $patient = Patient::withoutGlobalScope('clinic')->where('upload_token', $token)->where('upload_expires_at', '>', now())->firstOrFail();
        app()->instance('clinic.id', (int) $patient->clinic_id);
        apply_country();

        return $patient;
    }

    public function show(string $token)
    {
        return view('upload', ['patient' => $this->patient($token), 'token' => $token]);
    }

    public function store(Request $r, string $token)
    {
        $patient = $this->patient($token);
        $r->validate(PatientFile::RULES + ['consent' => 'accepted']);
        abort_if($patient->files()->count() + count($r->file('files')) > 50, 422);
        PatientFile::storeFor($patient, $r->file('files'), $r->kind);
        ClinicNotification::send(t('ملفات جديدة من مريض'), $patient->name, 'info', route('patients.show', $patient));

        return back()->with('success', t('تم استلام ملفاتك، شكراً لك.'));
    }
}
