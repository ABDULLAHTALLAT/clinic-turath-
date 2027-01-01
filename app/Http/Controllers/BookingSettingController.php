<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class BookingSettingController extends Controller
{
    public function edit()
    {
        return view('booking.settings', ['cfg' => Booking::config(), 'site' => SiteController::clinicSite()]);
    }

    public function update(Request $r)
    {
        $d = $r->validate([
            'mode' => 'required|in:clock,queue',
            'step' => ['required', Rule::in([10, 15, 20, 30, 45, 60])],
            'work_start' => 'required|date_format:H:i',
            'work_end' => 'required|date_format:H:i|different:work_start',
            'days_off' => 'nullable|array|max:6',
            'days_off.*' => 'integer|between:0,6',
            'fields' => 'required|array',
            'fields.*' => 'in:hidden,optional,required',
            'services' => 'nullable|string|max:1000',
            'custom' => 'nullable|array|max:5',
            'custom.*.label' => 'nullable|string|max:60',
            'wa_notify_phone' => 'nullable|string|max:30',
            'wa_booking_template' => 'nullable|regex:/^[a-z0-9_]+$/',
        ]);
        $custom = [];
        foreach ($d['custom'] ?? [] as $i => $f) {
            if (filled($f['label'] ?? null)) {
                $custom[] = ['label' => trim($f['label']), 'required' => $r->boolean("custom.$i.required")];
            }
        }
        $services = array_values(array_filter(array_map(fn ($x) => mb_substr(trim($x), 0, 50), preg_split('/\R/u', $d['services'] ?? ''))));

        $save = fn ($k, $v) => Setting::updateOrCreate(['key' => $k], ['value' => $v ?? '']);
        $save('booking_config', json_encode([
            'mode' => $d['mode'], 'step' => (int) $d['step'], 'days_off' => array_map('intval', $d['days_off'] ?? []),
            'fields' => array_intersect_key($d['fields'], Booking::OPTIONAL), 'custom' => $custom, 'services' => $services,
        ], JSON_UNESCAPED_UNICODE));
        foreach (['work_start', 'work_end', 'wa_notify_phone', 'wa_booking_template'] as $k) {
            $save($k, $d[$k] ?? '');
        }
        Cache::forget('clinic.settings.'.clinic_id());

        return back()->with('success', t('تم الحفظ'));
    }
}
