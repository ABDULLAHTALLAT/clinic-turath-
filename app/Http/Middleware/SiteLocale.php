<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SiteLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', $request->user()?->locale ?? 'ar');
        app()->setLocale(array_key_exists($locale, config('languages')) ? $locale : 'ar');

        return $next($request);
    }
}
