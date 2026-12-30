<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::where('clinic_id', clinic_id())->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => 'receptionist'])]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:admin,doctor,receptionist',
            'password' => 'required|string|min:6',
        ]);
        User::create($d + ['clinic_id' => clinic_id()]);

        return redirect()->route('users.index')->with('success', t('تمت إضافة المستخدم'));
    }

    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $r, User $user)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:admin,doctor,receptionist',
            'password' => 'nullable|string|min:6',
        ]);
        if (! $d['password']) {
            unset($d['password']);
        }
        $user->update($d);

        return redirect()->route('users.index')->with('success', t('تم تحديث المستخدم'));
    }

    public function destroy(Request $r, User $user)
    {
        if ($user->id === $r->user()->id) {
            return back()->with('error', t('لا يمكنك حذف حسابك الحالي'));
        }
        $user->delete();

        return back()->with('success', t('تم حذف المستخدم'));
    }
}
