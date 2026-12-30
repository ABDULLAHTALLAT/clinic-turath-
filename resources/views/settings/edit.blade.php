@extends('layouts.app')
@section('title', 'الإعدادات')
@section('content')
<div class="page-head"><div><h1>إعدادات العيادة</h1><p class="muted">بيانات العيادة تظهر في الوصفات والفواتير</p></div></div>
<form class="card" method="POST" action="{{ route('settings.update') }}">@csrf @method('PUT')
  <div class="form-grid">
    <x-field name="clinic_name" label="اسم العيادة" :value="setting('clinic_name')" required />
    <x-field name="clinic_phone" label="هاتف العيادة" :value="setting('clinic_phone')" />
    <x-field name="clinic_email" label="البريد الإلكتروني" type="email" :value="setting('clinic_email')" />
    <x-field name="clinic_whatsapp" label="رقم الواتساب" :value="setting('clinic_whatsapp')" />
    <x-field name="facebook" label="رابط فيسبوك" :value="setting('facebook')" />
    <x-field name="instagram" label="رابط انستجرام" :value="setting('instagram')" />
    <x-field name="tiktok" label="رابط تيك توك" :value="setting('tiktok')" />
    <x-field name="currency" label="العملة" :value="setting('currency', country('currency'))" />
    <x-field name="country" label="الدولة" type="select" :options="array_map(fn ($c) => $c['ar'], config('countries'))" :value="setting('country', 'EG')" required />
    <x-field name="tax_number" label="الرقم الضريبي" :value="setting('tax_number')" />
    <x-field name="tax_rate" label="نسبة الضريبة الافتراضية %" type="number" step="0.01" min="0" :value="setting('tax_rate', country('tax_rate'))" />
    <x-field name="clinic_address" label="العنوان" :value="setting('clinic_address')" span="2" />
    <x-field name="work_start" label="بداية العمل" type="time" :value="setting('work_start', '09:00')" />
    <x-field name="work_end" label="نهاية العمل" type="time" :value="setting('work_end', '21:00')" />
    <x-field name="welcome_text" label="عبارة الترحيب في الرئيسية" :value="setting('welcome_text')" span="2" />
    <x-field name="footer_note" label="عبارة أسفل الوصفات والفواتير" :value="setting('footer_note')" span="2" />
  </div>
  <div class="form-actions"><button class="btn primary"><i class="bi bi-check2-circle"></i> حفظ الإعدادات</button></div>
</form>
@endsection
