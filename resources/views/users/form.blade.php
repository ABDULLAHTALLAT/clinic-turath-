@extends('layouts.app')
@section('title', $user->exists ? 'تعديل مستخدم' : 'مستخدم جديد')
@section('content')
<div class="page-head"><h1>{{ $user->exists ? 'تعديل المستخدم' : 'إضافة مستخدم' }}</h1><a class="btn" href="{{ route('users.index') }}"><i class="bi bi-arrow-right"></i> رجوع</a></div>
<form class="card" method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">@csrf @if($user->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="name" label="الاسم" :value="$user->name" required />
    <x-field name="email" label="البريد الإلكتروني" type="email" :value="$user->email" required />
    <x-field name="phone" label="الهاتف" :value="$user->phone" />
    <x-field name="role" label="الدور" type="select" :options="config('clinic.roles')" :value="$user->role" required />
    <x-field name="password" :label="$user->exists ? 'كلمة مرور جديدة (اتركها فارغة للإبقاء)' : 'كلمة المرور'" type="password" :required="!$user->exists" span="2" />
  </div>
  <div class="form-actions"><a class="btn" href="{{ route('users.index') }}">إلغاء</a><button class="btn primary"><i class="bi bi-check2-circle"></i> حفظ</button></div>
</form>
@endsection
