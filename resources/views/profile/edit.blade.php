@extends('layouts.app')
@section('title', t('ملفي الشخصي'))
@section('content')
<div class="page-head"><div><h1>{{ t('ملفي الشخصي') }}</h1><p class="muted">{{ t(config('clinic.roles.'.$user->role)) }}</p></div></div>
<form class="card" method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
  <div class="form-grid">
    <x-field name="name" :label="t('الاسم')" :value="$user->name" required />
    <x-field name="email" :label="t('البريد الإلكتروني')" type="email" :value="$user->email" required />
    <x-field name="phone" :label="t('الهاتف')" :value="$user->phone" span="2" />
  </div>
  <div class="mt"><x-pick-languages :selected="old('languages', $user->languages ?? [])" /></div>
  <div class="card-head mt"><h3><i class="bi bi-key-fill"></i> {{ t('تغيير كلمة المرور') }}</h3></div>
  <div class="form-grid">
    <x-field name="current_password" :label="t('كلمة المرور الحالية')" type="password" span="2" />
    <x-field name="password" :label="t('كلمة المرور الجديدة')" type="password" />
    <x-field name="password_confirmation" :label="t('تأكيد كلمة المرور')" type="password" />
  </div>
  <div class="form-actions"><button class="btn primary"><i class="bi bi-check2-circle"></i> {{ t('حفظ التغييرات') }}</button></div>
</form>
@endsection
