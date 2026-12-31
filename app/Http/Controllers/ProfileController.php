<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $r)
    {
        $u = $r->user();
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($u->id)],
            'phone' => 'nullable|string|max:30',
            'current_password' => 'nullable|required_with:password|string',
            'password' => 'nullable|string|min:6|confirmed',
            'languages' => 'nullable|array|max:2',
            'languages.*' => ['distinct', Rule::in(array_keys(config('languages')))],
        ], ['languages.max' => t('هي لغتين بس')]);
        if ($d['languages'] ?? null) {
            $u->languages = array_values($d['languages']);
            if (! in_array($u->locale, $u->languages, true)) {
                $u->locale = $u->languages[0];
                $r->session()->put('locale', $u->locale);
            }
        }

        if ($d['password'] ?? null) {
            if (! Hash::check($d['current_password'], $u->password)) {
                return back()->withErrors(['current_password' => t('كلمة المرور الحالية غير صحيحة')]);
            }
            $u->password = $d['password'];
        }
        $u->fill(['name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null])->save();

        return back()->with('success', t('تم تحديث ملفك الشخصي'));
    }
}
