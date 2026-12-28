<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SiteLocale
{
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale($request->session()->get('locale', 'ar'));

        return $next($request);
    }
}
