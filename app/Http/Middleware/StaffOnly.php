<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StaffOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (clinic_id() !== 1 && ! setting('clinic_name')) {
            return redirect()->route('setup');
        }
        apply_country();
        if ($spec = config('demos.specialties.'.setting('clinic_specialty'))) {
            config(['clinic.types' => ['كشف', 'استشارة', 'متابعة', ...$spec['services']]]);
        }

        return $next($request);
    }
}
