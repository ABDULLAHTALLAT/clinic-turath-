<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Mail};

class OtpController extends Controller
{
    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:30',
            'privacy' => 'accepted',
            'languages' => 'required|array|min:1|max:2',
            'languages.*' => ['distinct', \Illuminate\Validation\Rule::in(array_keys(config('languages')))],
            'country' => ['required', \Illuminate\Validation\Rule::in(array_keys(config('countries')))],
        ], ['languages.max' => t('هي لغتين بس'), 'languages.required' => t('اختر لغتين')]);
        $data['password'] = Hash::make($data['password']);
        unset($data['privacy']);
        $data['languages'] = array_values($data['languages']);
        $data['locale'] = in_array(app()->getLocale(), $data['languages'], true) ? app()->getLocale() : $data['languages'][0];
        session(['locale' => $data['locale']]);
        session(['country' => $data['country']]);

        return $this->send($r, $data);
    }

    public function show(Request $r)
    {
        $p = $r->session()->get('otp');

        return $p ? view('company.verify', ['email' => $p['data']['email']]) : redirect()->route('register');
    }

    public function resend(Request $r)
    {
        $p = $r->session()->get('otp');

        return $p ? $this->send($r, $p['data']) : redirect()->route('register');
    }

    public function verify(Request $r)
    {
        $p = $r->session()->get('otp');
        if (! $p || now()->timestamp > $p['expires'] || $p['tries'] >= 5) {
            return back()->withErrors(tx('انتهت صلاحية الرمز، اطلب رمزاً جديداً.', 'Code expired, request a new one.'));
        }
        if (! Hash::check((string) $r->input('code'), $p['hash'])) {
            $r->session()->put('otp.tries', $p['tries'] + 1);

            return back()->withErrors(tx('الرمز غير صحيح.', 'Wrong code.'));
        }
        abort_if(User::where('email', $p['data']['email'])->exists(), 422);
        // كلمة المرور مشفرة بالفعل، ولا يُعاد تشفيرها
        $user = User::create($p['data'] + ['role' => 'admin']);
        $user->update(['clinic_id' => $user->id + 1000]);
        $r->session()->forget('otp');
        Auth::login($user);
        $r->session()->regenerate();

        return redirect()->route('setup');
    }

    private function send(Request $r, array $data)
    {
        $code = (string) random_int(1000, 9999);
        try {
            Mail::send('mail.otp', ['code' => $code, 'name' => $data['name']], fn ($m) => $m->to($data['email'])->subject(tx('رمز التحقق - تراث ميد', 'Your Turath Med code')));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(tx('تعذر إرسال البريد، حاول لاحقاً.', 'Could not send the email, try again later.'));
        }
        $r->session()->put('otp', ['data' => $data, 'hash' => Hash::make($code), 'expires' => now()->addMinutes(10)->timestamp, 'tries' => 0]);

        return redirect()->route('otp.show');
    }
}
