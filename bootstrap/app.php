<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // رابط المعمل السري هو التصريح، ليقبل الرفع من أنظمة المعامل
        $middleware->validateCsrfTokens(except: ['lab/*']);
        $middleware->web(append: [\App\Http\Middleware\SiteLocale::class]);
        $middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
