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

        return view('company.inbox', ['items' => ContactMessage::latest()->paginate(20)]);
    }

    public function email(Request $r)
    {
        $data = $r->validate(['contact_email' => 'required|email']);
        Setting::updateOrCreate(['key' => 'contact_email'], ['value' => $data['contact_email']]);
        Cache::forget('clinic.settings.'.clinic_id());

        return back()->with('success', t('تم حفظ البريد'));
    }
}
