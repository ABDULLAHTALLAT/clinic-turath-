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
        \Illuminate\Auth\Notifications\ResetPassword::toMailUsing(fn ($user, string $token) => (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('تغيير كلمة المرور - Turath Med')
            ->greeting('أهلاً '.$user->name)
            ->line('وصلنا طلب لتغيير كلمة مرور حسابك.')
            ->action('تغيير كلمة المرور', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('الرابط صالح لمدة 60 دقيقة. لو لم تطلب ذلك تجاهل الرسالة.'));
        Paginator::defaultView('pagination.custom');
        Paginator::defaultSimpleView('pagination.custom');

        View::composer('layouts.app', function ($view) {
            $view->with('notifUnread', ClinicNotification::whereNull('read_at')->count())
                 ->with('notifLatest', ClinicNotification::latest('id')->limit(6)->get());
        });
    }
}
