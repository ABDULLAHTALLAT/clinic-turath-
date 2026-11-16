@extends('layouts.app')
@section('title', 'ملفي الشخصي')
@section('content')
<div class="page-head"><div><h1>ملفي الشخصي</h1><p class="muted">{{ config('clinic.roles.'.$user->role) }}</p></div></div>
<form class="card" method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
  <div class="form-grid">
    <x-field name="name" label="الاسم" :value="$user->name" required />
    <x-field name="email" label="البريد الإلكتروني" type="email" :value="$user->email" required />
    <x-field name="phone" label="الهاتف" :value="$user->phone" span="2" />
  </div>
  <div class="card-head mt"><h3><i class="bi bi-key-fill"></i> تغيير كلمة المرور</h3></div>
  <div class="form-grid">
    <x-field name="current_password" label="كلمة المرور الحالية" type="password" span="2" />
    <x-field name="password" label="كلمة المرور الجديدة" type="password" />
    <x-field name="password_confirmation" label="تأكيد كلمة المرور" type="password" />
  </div>
  <div class="form-actions"><button class="btn primary"><i class="bi bi-check2-circle"></i> حفظ التغييرات</button></div>
</form>
@endsection
