@extends('layouts.app')
@section('title', t('الإعدادات'))
@section('content')
<div class="page-head"><div><h1>{{ t('إعدادات العيادة') }}</h1><p class="muted">{{ t('بيانات العيادة تظهر في الوصفات والفواتير') }}</p></div></div>
<form class="card" method="POST" action="{{ route('settings.update') }}">@csrf @method('PUT')
  <div class="form-grid">
    <x-field name="clinic_name" :label="t('اسم العيادة')" :value="setting('clinic_name')" required />
    <x-field name="clinic_phone" :label="t('هاتف العيادة')" :value="setting('clinic_phone')" />
    <x-field name="clinic_email" :label="t('البريد الإلكتروني')" type="email" :value="setting('clinic_email')" />
    <x-field name="clinic_whatsapp" :label="t('رقم الواتساب')" :value="setting('clinic_whatsapp')" />
    <x-field name="facebook" :label="t('رابط فيسبوك')" :value="setting('facebook')" />
    <x-field name="instagram" :label="t('رابط انستجرام')" :value="setting('instagram')" />
    <x-field name="tiktok" :label="t('رابط تيك توك')" :value="setting('tiktok')" />
    <x-field name="currency" :label="t('العملة')" :value="setting('currency', country('currency'))" />
    <x-field name="country" :label="t('الدولة')" type="select" :options="array_map(fn ($c) => $c['ar'], config('countries'))" :value="setting('country', 'EG')" required />
    <x-field name="tax_number" :label="t('الرقم الضريبي')" :value="setting('tax_number')" />
    <x-field name="tax_rate" :label="t('نسبة الضريبة الافتراضية %')" type="number" step="0.01" min="0" :value="setting('tax_rate', country('tax_rate'))" />
    <x-field name="clinic_address" :label="t('العنوان')" :value="setting('clinic_address')" span="2" />
    <x-field name="work_start" :label="t('بداية العمل')" type="time" :value="setting('work_start', '09:00')" />
    <x-field name="work_end" :label="t('نهاية العمل')" type="time" :value="setting('work_end', '21:00')" />
    <x-field name="welcome_text" :label="t('عبارة الترحيب في الرئيسية')" :value="setting('welcome_text')" span="2" />
    <x-field name="footer_note" :label="t('عبارة أسفل الوصفات والفواتير')" :value="setting('footer_note')" span="2" />
  </div>
  <div class="card-head mt"><h3><i class="bi bi-whatsapp"></i> {{ t('رسائل واتساب التلقائية') }}</h3></div>
  <p class="muted sm">{{ t('تحتاج حساب WhatsApp Business API من Meta وقالب رسالة معتمد بأربعة متغيرات: المريض، العيادة، التاريخ، الوقت.') }}</p>
  <div class="form-grid">
    <x-field name="wa_phone_id" label="Phone Number ID" :value="setting('wa_phone_id')" />
    <x-field name="wa_token" :label="setting('wa_token') ? t('التوكن (محفوظ، اتركه فارغاً للإبقاء)') : 'Access Token'" type="password" />
    <x-field name="wa_template" :label="t('اسم قالب التأكيد')" :value="setting('wa_template')" />
    <x-field name="wa_reminder_template" :label="t('اسم قالب التذكير (اختياري)')" :value="setting('wa_reminder_template')" />
    <x-field name="wa_language" :label="t('كود لغة القالب (ar أو en_US)')" :value="setting('wa_language', 'ar')" />
  </div>
  <div class="form-actions"><button class="btn primary"><i class="bi bi-check2-circle"></i> {{ t('حفظ الإعدادات') }}</button></div>
</form>
@endsection
