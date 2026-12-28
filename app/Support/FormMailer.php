<?php

namespace App\Support;

use Illuminate\Support\Facades\Mail;

class FormMailer
{
    /** يرسل بيانات أي فورم إلى البريد المحدد من لوحة الإدارة. */
    public static function send(string $title, array $fields): void
    {
        if (! $to = setting('contact_email')) {
            return;
        }
        $body = collect($fields)->filter()->map(fn ($v, $k) => "$k: $v")->implode("\n");
        try {
            Mail::raw($body, fn ($m) => $m->to($to)->subject($title));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
