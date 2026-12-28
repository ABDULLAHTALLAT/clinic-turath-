<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        static $all = [];
        $id = clinic_id();
        $all = $all[$id] ?? null ? $all : $all + [$id => Cache::rememberForever('clinic.settings.'.$id, fn () => \App\Models\Setting::pluck('value', 'key')->all())];

        return ($all[$id][$key] ?? null) !== null && $all[$id][$key] !== '' ? $all[$id][$key] : $default;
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
        return number_format((float) $v, 2).' '.setting('currency', 'ج.م');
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
