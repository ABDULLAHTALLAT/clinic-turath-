@extends('layouts.app')
@section('title', $user->exists ? t('تعديل مستخدم') : t('مستخدم جديد'))
@section('content')
<div class="page-head"><h1>{{ $user->exists ? t('تعديل المستخدم') : t('إضافة مستخدم') }}</h1><a class="btn" href="{{ route('users.index') }}"><i class="bi bi-arrow-right"></i> {{ t('رجوع') }}</a></div>
<form class="card" method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">@csrf @if($user->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="name" :label="t('الاسم')" :value="$user->name" required />
    <x-field name="email" :label="t('البريد الإلكتروني')" type="email" :value="$user->email" required />
    <x-field name="phone" :label="t('الهاتف')" :value="$user->phone" />
    <x-field name="role" :label="t('الدور')" type="select" :options="array_map('t', config('clinic.roles'))" :value="$user->role" required />
    <x-field name="password" :label="$user->exists ? t('كلمة مرور جديدة (اتركها فارغة للإبقاء)') : t('كلمة المرور')" type="password" :required="!$user->exists" span="2" />
  </div>
  <div class="form-actions"><a class="btn" href="{{ route('users.index') }}">{{ t('إلغاء') }}</a><button class="btn primary"><i class="bi bi-check2-circle"></i> {{ t('حفظ') }}</button></div>
</form>
@endsection
