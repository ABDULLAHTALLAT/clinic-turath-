<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function email(Request $r)
    {
        $data = $r->validate(['email' => 'required|email']);
        try {
            Password::sendResetLink($data);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['email' => t('تعذر إرسال البريد، حاول لاحقاً.')]);
        }

        // نفس الرسالة سواء كان البريد مسجلاً أم لا
        return back()->with('success', t('لو البريد مسجل عندنا ستصلك رسالة بها رابط تغيير كلمة المرور.'));
    }

    public function edit(Request $r, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $r->query('email')]);
    }

    public function update(Request $r)
    {
        $data = $r->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|min:8|confirmed']);
        $status = Password::reset($data + ['password_confirmation' => $r->password_confirmation], function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', t('تم تغيير كلمة المرور، سجّل دخولك الآن.'))
            : back()->withErrors(['email' => t('الرابط غير صالح أو انتهت صلاحيته، اطلب رابطاً جديداً.')]);
    }
}
