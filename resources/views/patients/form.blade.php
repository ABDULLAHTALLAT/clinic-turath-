@extends('layouts.app')
@section('title', $patient->exists ? t('تعديل مريض') : t('مريض جديد'))
@section('content')
<div class="page-head"><div><h1>{{ $patient->exists ? t('تعديل بيانات المريض') : t('إضافة مريض جديد') }}</h1></div><a class="btn" href="{{ url()->previous() }}"><i class="bi bi-arrow-right"></i> {{ t('رجوع') }}</a></div>
<form class="card" method="POST" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
  @csrf @if($patient->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="name" :label="t('الاسم بالكامل')" :value="$patient->name" required />
    <x-field name="phone" :label="t('رقم الهاتف')" :value="$patient->phone" />
    <x-field name="gender" :label="t('النوع')" type="select" :options="['male'=>t('ذكر'),'female'=>t('أنثى')]" :value="$patient->gender ?: 'male'" required />
    <x-field name="birth_date" :label="t('تاريخ الميلاد')" type="date" :value="$patient->birth_date" />
    <x-field name="blood_type" :label="t('فصيلة الدم')" type="select" :options="array_combine(config('clinic.blood'), config('clinic.blood'))" :value="$patient->blood_type" />
    <x-field name="email" :label="t('البريد الإلكتروني')" type="email" :value="$patient->email" />
    <x-field name="address" :label="t('العنوان')" :value="$patient->address" />
    <x-field name="emergency_contact" :label="t('رقم للطوارئ')" :value="$patient->emergency_contact" />
    <x-field name="allergies" :label="t('الحساسية')" type="textarea" :value="$patient->allergies" span="2" :placeholder="t('مثال: حساسية من البنسلين')" />
    <x-field name="chronic_diseases" :label="t('الأمراض المزمنة')" type="textarea" :value="$patient->chronic_diseases" span="2" />
    <x-field name="notes" :label="t('ملاحظات')" type="textarea" :value="$patient->notes" span="2" />
    <div class="field span2"><div class="checks"><label><input type="checkbox" name="whatsapp_opt_out" value="1" @checked(old('whatsapp_opt_out', $patient->whatsapp_opt_out))> {{ t('المريض لا يريد رسائل واتساب') }}</label></div></div>
  </div>
  <div class="form-actions"><a class="btn" href="{{ route('patients.index') }}">{{ t('إلغاء') }}</a><button class="btn primary"><i class="bi bi-check2-circle"></i> {{ t('حفظ') }}</button></div>
</form>
@endsection
