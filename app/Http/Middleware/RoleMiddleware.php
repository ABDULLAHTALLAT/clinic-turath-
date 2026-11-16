<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        abort_unless($user && $user->hasRole(...$roles), 403, 'ليس لديك صلاحية للوصول لهذه الصفحة');

        return $next($request);
    }
}
