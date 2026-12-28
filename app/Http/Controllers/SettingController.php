<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public const KEYS = ['clinic_name', 'clinic_phone', 'clinic_email', 'clinic_address', 'currency', 'work_start', 'work_end', 'welcome_text', 'footer_note', 'clinic_whatsapp', 'facebook', 'instagram', 'tiktok'];

    public function edit()
    {
        return view('settings.edit');
    }

    public function update(Request $r)
    {
        $r->validate(['clinic_name' => 'required|string|max:120', 'clinic_email' => 'nullable|email', 'facebook' => 'nullable|url:http,https', 'instagram' => 'nullable|url:http,https', 'tiktok' => 'nullable|url:http,https', 'clinic_whatsapp' => 'nullable|string|max:30']);
        foreach (self::KEYS as $k) {
            Setting::updateOrCreate(['key' => $k], ['value' => $r->input($k)]);
        }
        Cache::forget('clinic.settings.'.clinic_id());

        return back()->with('success', 'تم حفظ الإعدادات');
    }
}
