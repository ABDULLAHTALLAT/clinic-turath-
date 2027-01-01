<?php

namespace App\Support;

use App\Models\{Appointment, Doctor};
use Carbon\Carbon;

/** قواعد الحجز التي يحددها الطبيب: الطريقة، حقول الفورم، الأيام والمواعيد المتاحة. */
class Booking
{
    public const OPTIONAL = ['service' => 'الخدمة', 'email' => 'البريد الإلكتروني', 'note' => 'ملاحظات'];

    public static function config(): array
    {
        $c = json_decode((string) setting('booking_config'), true) ?: [];

        return $c + [
            'mode' => 'clock',            // clock: المريض يختار الساعة — queue: يختار اليوم ويأخذ دور
            'step' => 30,
            'days_off' => [],             // 0 = الأحد ... 6 = السبت
            'fields' => ['service' => 'optional', 'email' => 'optional', 'note' => 'optional'],
            'custom' => [],               // [['label' => ..., 'required' => bool]]
            'services' => [],
        ];
    }

    /** باقي الشهر الحالي وشهران بعده. */
    public static function lastDay(): Carbon
    {
        return today()->startOfMonth()->addMonthsNoOverflow(2)->endOfMonth();
    }

    public static function open(string $date): bool
    {
        return $date >= today()->toDateString() && $date <= self::lastDay()->toDateString()
            && ! in_array(Carbon::parse($date)->dayOfWeek, self::config()['days_off']);
    }

    /** كل مواعيد اليوم وهل هي متاحة. يدعم دواماً يمتد بعد منتصف الليل. */
    public static function slots(string $date): array
    {
        if (! self::open($date)) {
            return [];
        }
        [$sh, $sm] = array_map('intval', explode(':', setting('work_start', '09:00')));
        [$eh, $em] = array_map('intval', explode(':', setting('work_end', '21:00')));
        $from = $sh * 60 + $sm;
        $to = $eh * 60 + $em;
        $to += $to <= $from ? 1440 : 0;

        $doctors = Doctor::where('active', true)->count();
        $taken = Appointment::whereDate('date', $date)->whereNotIn('status', ['cancelled', 'no_show'])->pluck('time')
            ->map(fn ($t) => substr((string) $t, 0, 5))->countBy();
        $isToday = $date === today()->toDateString();
        $now = now()->format('H:i');

        $slots = [];
        for ($m = $from, $step = max(5, (int) self::config()['step']); $m < $to; $m += $step) {
            $t = sprintf('%02d:%02d', intdiv($m, 60) % 24, $m % 60);
            $slots[] = ['t' => $t, 'free' => $taken->get($t, 0) < $doctors && ! ($isToday && $t <= $now)];
        }
        usort($slots, fn ($a, $b) => $a['t'] <=> $b['t']);

        return $slots;
    }

    public static function rules(): array
    {
        $c = self::config();
        $need = fn (string $k) => ($c['fields'][$k] ?? 'optional') === 'required' ? 'required' : 'nullable';
        $rules = [
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'date' => 'required|date_format:Y-m-d|after_or_equal:today|before_or_equal:'.self::lastDay()->toDateString(),
            'time' => ($c['mode'] === 'queue' ? 'nullable' : 'required').'|date_format:H:i',
            'note' => $need('note').'|string|max:500',
            'email' => $need('email').'|email|max:190',
            'service' => $need('service').'|string|max:50',
        ];
        foreach ($c['custom'] as $i => $f) {
            $rules["custom.$i"] = (empty($f['required']) ? 'nullable' : 'required').'|string|max:200';
        }

        return $rules;
    }
}
