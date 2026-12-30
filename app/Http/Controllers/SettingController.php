<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public const KEYS = ['clinic_name', 'clinic_phone', 'clinic_email', 'clinic_address', 'currency', 'work_start', 'work_end', 'welcome_text', 'footer_note', 'clinic_whatsapp', 'facebook', 'instagram', 'tiktok', 'country', 'tax_number', 'tax_rate'];

    public function edit()
    {
        return view('settings.edit');
    }

    public function update(Request $r)
    {
        $r->validate(['clinic_name' => 'required|string|max:120', 'clinic_email' => 'nullable|email', 'facebook' => 'nullable|url:http,https', 'instagram' => 'nullable|url:http,https', 'tiktok' => 'nullable|url:http,https', 'clinic_whatsapp' => 'nullable|string|max:30', 'country' => ['required', \Illuminate\Validation\Rule::in(array_keys(config('countries')))], 'tax_number' => 'nullable|string|max:30', 'tax_rate' => 'nullable|numeric|min:0|max:100', 'currency' => 'nullable|string|max:10']);
        // عند تغيير الدولة تتغير العملة ونسبة الضريبة تلقائياً
        if ($r->country !== setting('country', 'EG')) {
            $r->merge(['currency' => country('currency', $r->country), 'tax_rate' => country('tax_rate', $r->country)]);
        }
        foreach (self::KEYS as $k) {
            Setting::updateOrCreate(['key' => $k], ['value' => $r->input($k)]);
        }
        Cache::forget('clinic.settings.'.clinic_id());

        return back()->with('success', 'تم حفظ الإعدادات');
    }
}
