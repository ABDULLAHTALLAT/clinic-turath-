<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    public function send(Request $r, Patient $patient)
    {
        $d = $r->validate(['channel' => 'required|in:email,whatsapp', 'message' => 'required|string|max:2000']);
        if ($d['channel'] === 'whatsapp') {
            $n = preg_replace('/\D/', '', (string) $patient->phone);
            if (strlen($n) === 11 && str_starts_with($n, '01')) {
                $n = '2'.$n;
            }

            return $n ? redirect()->away('https://wa.me/'.$n.'?text='.rawurlencode($d['message'])) : back()->withErrors('لا يوجد رقم للمريض');
        }
        if (! $patient->email) {
            return back()->withErrors('أضف بريد المريض أولاً');
        }
        try {
            Mail::raw($d['message'], fn ($m) => $m->to($patient->email)->replyTo(setting('contact_email', config('mail.from.address')))->subject(setting('clinic_name', 'Turath Med')));
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors('تعذر إرسال البريد');
        }

        return back()->with('success', 'تم إرسال الرسالة');
    }
}
