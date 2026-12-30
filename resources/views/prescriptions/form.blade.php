@extends('layouts.app')
@section('title', $prescription->exists ? t('تعديل وصفة') : t('وصفة جديدة'))
@section('content')
<div class="page-head"><h1>{{ $prescription->exists ? t('تعديل الوصفة الطبية') : t('وصفة طبية جديدة') }}</h1><a class="btn" href="{{ route('prescriptions.index') }}"><i class="bi bi-arrow-right"></i> {{ t('رجوع') }}</a></div>
@php $oldItems = old('items'); $rowsData = $oldItems ? collect($oldItems)->values() : collect($rows); @endphp
<form class="card" method="POST" action="{{ $prescription->exists ? route('prescriptions.update', $prescription) : route('prescriptions.store') }}">
  @csrf @if($prescription->exists) @method('PUT') @endif
  <input type="hidden" name="medical_record_id" value="{{ old('medical_record_id', $prescription->medical_record_id) }}">
  <div class="form-grid">
    <x-field name="patient_id" :label="t('المريض')" type="select" :options="$patients" :value="$prescription->patient_id" required />
    <x-field name="doctor_id" :label="t('الطبيب')" type="select" :options="$doctors" :value="$prescription->doctor_id" required />
    <x-field name="date" :label="t('التاريخ')" type="date" :value="$prescription->date" required />
    <x-field name="diagnosis" :label="t('التشخيص')" :value="$prescription->diagnosis" />
  </div>
  <div class="card-head mt"><h3><i class="bi bi-capsule-pill"></i> {{ t('الأدوية') }}</h3></div>
  @error('items')<div class="err" style="margin-bottom:8px">{{ $message }}</div>@enderror
  <div>
    <div data-rows><div class="rows">
      @foreach($rowsData as $i => $row)
      <div class="row-item row-rx">
        <input name="items[{{ $i }}][medicine]" list="meds" placeholder="{{ t('اسم الدواء') }}" value="{{ $row['medicine'] ?? '' }}">
        <input name="items[{{ $i }}][dosage]" placeholder="{{ t('الجرعة') }}" value="{{ $row['dosage'] ?? '' }}">
        <input name="items[{{ $i }}][frequency]" placeholder="{{ t('التكرار (مرتين يومياً)') }}" value="{{ $row['frequency'] ?? '' }}">
        <input name="items[{{ $i }}][duration]" placeholder="{{ t('المدة') }}" value="{{ $row['duration'] ?? '' }}">
        <input name="items[{{ $i }}][instructions]" placeholder="{{ t('تعليمات (بعد الأكل)') }}" value="{{ $row['instructions'] ?? '' }}">
        <button type="button" class="btn ico danger" data-remove-row><i class="bi bi-x-lg"></i></button>
      </div>@endforeach
    </div></div>
    <template><div class="row-item row-rx">
      <input name="items[__i__][medicine]" list="meds" placeholder="{{ t('اسم الدواء') }}"><input name="items[__i__][dosage]" placeholder="{{ t('الجرعة') }}"><input name="items[__i__][frequency]" placeholder="{{ t('التكرار (مرتين يومياً)') }}">
      <input name="items[__i__][duration]" placeholder="{{ t('المدة') }}"><input name="items[__i__][instructions]" placeholder="{{ t('تعليمات (بعد الأكل)') }}"><button type="button" class="btn ico danger" data-remove-row><i class="bi bi-x-lg"></i></button></div></template>
    <button type="button" class="btn mt" data-add-row><i class="bi bi-plus-circle"></i> {{ t('إضافة دواء') }}</button>
  </div>
  <datalist id="meds">@foreach(config('clinic.medicines') as $m)<option value="{{ $m }}">@endforeach</datalist>
  <div class="form-grid mt"><x-field name="notes" :label="t('ملاحظات وتعليمات عامة')" type="textarea" :value="$prescription->notes" span="2" /></div>
  <div class="form-actions"><a class="btn" href="{{ route('prescriptions.index') }}">{{ t('إلغاء') }}</a><button class="btn primary"><i class="bi bi-check2-circle"></i> {{ t('حفظ الوصفة') }}</button></div>
</form>
@endsection
