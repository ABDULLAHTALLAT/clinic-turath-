<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        $all = Cache::rememberForever('clinic.settings.'.clinic_id(), fn () => \App\Models\Setting::pluck('value', 'key')->all());

        return ($all[$key] ?? null) !== null && $all[$key] !== '' ? $all[$key] : $default;
    }
}

if (! function_exists('fdate')) {
    function fdate($v, string $f = 'Y/m/d'): string
    {
        return $v ? Carbon::parse($v)->format($f) : '—';
    }
}

if (! function_exists('ftime')) {
    function ftime($v): string
    {
        if (! $v) {
            return '—';
        }
        $c = Carbon::parse($v);

        return $c->format('h:i').' '.($c->format('A') === 'AM' ? 'ص' : 'م');
    }
}

if (! function_exists('money')) {
    function money($v): string
    {
        return number_format((float) $v, country('decimals')).' '.setting('currency', country('currency'));
    }
}

if (! function_exists('badge')) {
    function badge(string $group, ?string $key): HtmlString
    {
        $v = config("clinic.$group.$key") ?: [$key ?? '—', 'muted'];

        return new HtmlString('<span class="badge b-'.$v[1].'">'.e($v[0]).'</span>');
    }
}

if (! function_exists('status_class')) {
    function status_class(?string $key): string
    {
        return config("clinic.status.$key.1", 'muted');
    }
}

if (! function_exists('tx')) {
    function tx(string $ar, string $en): string
    {
        return app()->getLocale() === 'ar' ? $ar : $en;
    }
}

if (! function_exists('clinic_id')) {
    function clinic_id(): int
    {
        return app()->bound('clinic.id') ? app('clinic.id') : (int) (auth()->user()?->clinic_id ?? 1);
    }
}

if (! function_exists('country')) {
    function country(?string $key = null, ?string $code = null)
    {
        $c = config('countries.'.($code ?? setting('country', 'EG'))) ?? config('countries.EG');

        return $key ? $c[$key] : $c;
    }
}

if (! function_exists('apply_country')) {
    /** يضبط توقيت الطلب الحالي حسب دولة العيادة. */
    function apply_country(): void
    {
        config(['app.timezone' => country('timezone')]);
        date_default_timezone_set(country('timezone'));
    }
}

if (! function_exists('wa_number')) {
    /** يحوّل رقم محلي أو دولي إلى صيغة wa.me. */
    function wa_number(?string $phone, ?string $code = null): string
    {
        $raw = trim((string) $phone);
        $n = preg_replace('/\D/', '', strtr($raw, array_combine(mb_str_split('٠١٢٣٤٥٦٧٨٩'), str_split('0123456789'))));
        if ($n === '') {
            return '';
        }
        if (str_starts_with($raw, '+')) {
            return $n;
        }
        if (str_starts_with($n, '00')) {
            return substr($n, 2);
        }
        $dial = country('dial', $code);
        // رقم مكتوب بمفتاح الدولة بالفعل
        if (str_starts_with($n, $dial) && strlen($n) >= strlen($dial) + 8) {
            return $n;
        }
        // رقم دولي لدولة أخرى من الدول المدعومة
        foreach (config('countries') as $c) {
            if (str_starts_with($n, $c['dial']) && strlen($n) >= strlen($c['dial']) + 8 && strlen($n) >= 11) {
                return $n;
            }
        }

        return $dial.ltrim($n, '0');
    }
}
