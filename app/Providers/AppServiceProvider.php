<?php

namespace App\Providers;

use App\Models\ClinicNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination.custom');
        Paginator::defaultSimpleView('pagination.custom');

        View::composer('layouts.app', function ($view) {
            $view->with('notifUnread', ClinicNotification::whereNull('read_at')->count())
                 ->with('notifLatest', ClinicNotification::latest('id')->limit(6)->get());
        });
    }
}
