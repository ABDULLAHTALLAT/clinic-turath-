@extends('layouts.app')
@section('title', $record->exists ? t('تعديل تقرير') : t('تقرير جديد'))
@section('content')
<div class="page-head"><h1>{{ $record->exists ? t('تعديل التقرير الطبي') : t('تقرير طبي جديد') }}</h1><a class="btn" href="{{ route('records.index') }}"><i class="bi bi-arrow-right"></i> {{ t('رجوع') }}</a></div>
<form class="card" method="POST" action="{{ $record->exists ? route('records.update', $record) : route('records.store') }}">
  @csrf @if($record->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="patient_id" :label="t('المريض')" type="select" :options="$patients" :value="$record->patient_id" required />
    <x-field name="doctor_id" :label="t('الطبيب')" type="select" :options="$doctors" :value="$record->doctor_id" required />
    <x-field name="visit_date" :label="t('تاريخ الزيارة')" type="date" :value="$record->visit_date" required />
    <x-field name="next_visit" :label="t('موعد المتابعة')" type="date" :value="$record->next_visit" />
    <x-field name="complaint" :label="t('الشكوى')" type="textarea" :value="$record->complaint" span="2" />
    <x-field name="diagnosis" :label="t('التشخيص')" type="textarea" :value="$record->diagnosis" span="2" />
    <x-field name="treatment" :label="t('خطة العلاج')" type="textarea" :value="$record->treatment" span="2" />
  </div>
  <div class="card-head mt"><h3><i class="bi bi-activity"></i> {{ t('العلامات الحيوية') }}</h3></div>
  <div class="form-grid" style="grid-template-columns:repeat(5,1fr)">
    <x-field name="blood_pressure" :label="t('الضغط')" :value="$record->blood_pressure" placeholder="120/80" />
    <x-field name="heart_rate" :label="t('النبض')" :value="$record->heart_rate" placeholder="72" />
    <x-field name="temperature" :label="t('الحرارة °C')" :value="$record->temperature" placeholder="37" />
    <x-field name="weight" :label="t('الوزن (كجم)')" :value="$record->weight" />
    <x-field name="height" :label="t('الطول (سم)')" :value="$record->height" />
  </div>
  <div class="form-grid mt"><x-field name="notes" :label="t('ملاحظات')" type="textarea" :value="$record->notes" span="2" /></div>
  <div class="form-actions"><a class="btn" href="{{ route('records.index') }}">{{ t('إلغاء') }}</a><button class="btn primary"><i class="bi bi-check2-circle"></i> {{ t('حفظ التقرير') }}</button></div>
</form>
<style>@media(max-width:900px){.form-grid[style*="repeat(5"]{grid-template-columns:1fr 1fr!important}}</style>
@endsection
