<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StaffOnly
{
    public function handle(Request $request, Closure $next)
    {
        // حسابات الموقع العام لا تدخل لوحة الإدارة أبداً (بيانات المرضى)
        return $request->user()->role === 'client' ? redirect()->route('site.my') : $next($request);
    }
}
