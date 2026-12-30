<?php

namespace App\Support;

use App\Models\Appointment;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

/**
 * إرسال رسائل المواعيد عبر WhatsApp Cloud API الرسمي.
 * يحتاج كل عيادة: رقم واتساب أعمال، Phone Number ID، توكن، وقالب معتمد من Meta
 * بأربعة متغيرات: {{1}} المريض، {{2}} العيادة، {{3}} التاريخ، {{4}} الوقت.
 */
class WhatsApp
{
    public static function configured(): bool
    {
        return setting('wa_token') && setting('wa_phone_id') && setting('wa_template');
    }

    public static function appointment(Appointment $a, string $template = 'wa_template'): void
    {
        $patient = $a->patient;
        if (! self::configured() || ! setting($template) || ! $patient || $patient->whatsapp_opt_out || ! ($to = wa_number($patient->phone))) {
            return;
        }
        try {
            $res = Http::withToken(Crypt::decryptString(setting('wa_token')))->timeout(8)
                ->post('https://graph.facebook.com/'.config('services.whatsapp.version', 'v23.0').'/'.setting('wa_phone_id').'/messages', [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'template',
                    'template' => [
                        'name' => setting($template),
                        'language' => ['code' => setting('wa_language', 'ar')],
                        'components' => [['type' => 'body', 'parameters' => array_map(
                            fn ($v) => ['type' => 'text', 'text' => (string) $v],
                            [$patient->name, setting('clinic_name'), fdate($a->date), substr((string) $a->time, 0, 5)]
                        )]],
                    ],
                ]);
            $a->forceFill(['wa_status' => $res->successful() ? 'sent' : 'failed'])->saveQuietly();
            if ($res->failed()) {
                logger()->warning('WhatsApp send failed', ['status' => $res->status(), 'error' => $res->json('error.message')]);
            }
        } catch (\Throwable $e) {
            report($e);
            $a->forceFill(['wa_status' => 'failed'])->saveQuietly();
        }
    }
}
