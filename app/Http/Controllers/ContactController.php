<?php

namespace App\Http\Controllers;

use App\Models\{ContactMessage, Setting};
use App\Support\FormMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContactController extends Controller
{
    public function send(Request $r)
    {
        app()->instance('clinic.id', 1);
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:3000',
        ]);
        ContactMessage::create($data);
        FormMailer::send(t('رسالة جديدة: ').$data['subject'], $data);

        return back()->with('success', tx('وصلت رسالتك، شكراً لك.', 'Message received, thank you.'));
    }

    public function inbox()
    {
        abort_unless(clinic_id() === 1, 403);

        return view('company.inbox', [
            'items' => ContactMessage::latest()->latest('id')->paginate(20)->withQueryString(),
            'selected' => request('to') ? ContactMessage::find(request('to')) : null,
        ]);
    }

    public function reply(Request $r, ContactMessage $message)
    {
        abort_unless(clinic_id() === 1, 403);
        $d = $r->validate(['channel' => 'required|in:email,whatsapp', 'subject' => 'required|string|max:150', 'body' => 'required|string|max:3000']);

        if ($d['channel'] === 'whatsapp') {
            $n = wa_number($message->phone);
            if (! $n) {
                return back()->withInput()->withErrors(t('لا يوجد رقم لهذا العميل'));
            }
            $message->update(['replied_at' => now()]);

            return redirect()->away('https://wa.me/'.$n.'?text='.rawurlencode($d['body']));
        }
        try {
            \Illuminate\Support\Facades\Mail::raw($d['body'], fn ($m) => $m->to($message->email)->replyTo(setting('contact_email') ?: config('mail.from.address'))->subject($d['subject']));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(t('تعذر إرسال البريد'));
        }
        $message->update(['replied_at' => now()]);

        return back()->with('success', t('تم إرسال الرسالة'));
    }

    public function email(Request $r)
    {
        abort_unless(clinic_id() === 1, 403);
        $data = $r->validate(['contact_email' => 'required|email']);
        Setting::updateOrCreate(['key' => 'contact_email'], ['value' => $data['contact_email']]);
        Cache::forget('clinic.settings.'.clinic_id());

        return back()->with('success', t('تم حفظ البريد'));
    }
}
