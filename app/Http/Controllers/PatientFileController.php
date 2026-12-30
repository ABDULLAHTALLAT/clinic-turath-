<?php

namespace App\Http\Controllers;

use App\Models\{AuditLog, Patient, PatientFile};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientFileController extends Controller
{
    public function link(Patient $patient)
    {
        $url = $patient->uploadUrl();
        $n = wa_number($patient->phone);
        $text = t('أهلاً ').$patient->name."\n".t('ارفع التحاليل والأشعة الخاصة بك من هذا الرابط:')."\n".$url;

        return $n ? redirect()->away('https://wa.me/'.$n.'?text='.rawurlencode($text)) : back()->with('success', $url);
    }

    public function store(Request $r, Patient $patient)
    {
        $r->validate(PatientFile::RULES);
        PatientFile::storeFor($patient, $r->file('files'), $r->kind, $r->user()->id);

        return back()->with('success', t('تم رفع الملفات'));
    }

    public function download(PatientFile $file)
    {
        AuditLog::record('viewed', $file);

        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    public function destroy(PatientFile $file)
    {
        $file->delete();

        return back()->with('success', t('تم حذف الملف'));
    }
}
