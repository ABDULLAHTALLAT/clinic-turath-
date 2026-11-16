@extends('layouts.app')
@section('title', $record->exists ? 'تعديل تقرير' : 'تقرير جديد')
@section('content')
<div class="page-head"><h1>{{ $record->exists ? 'تعديل التقرير الطبي' : 'تقرير طبي جديد' }}</h1><a class="btn" href="{{ route('records.index') }}"><i class="bi bi-arrow-right"></i> رجوع</a></div>
<form class="card" method="POST" action="{{ $record->exists ? route('records.update', $record) : route('records.store') }}">
  @csrf @if($record->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="patient_id" label="المريض" type="select" :options="$patients" :value="$record->patient_id" required />
    <x-field name="doctor_id" label="الطبيب" type="select" :options="$doctors" :value="$record->doctor_id" required />
    <x-field name="visit_date" label="تاريخ الزيارة" type="date" :value="$record->visit_date" required />
    <x-field name="next_visit" label="موعد المتابعة" type="date" :value="$record->next_visit" />
    <x-field name="complaint" label="الشكوى" type="textarea" :value="$record->complaint" span="2" />
    <x-field name="diagnosis" label="التشخيص" type="textarea" :value="$record->diagnosis" span="2" />
    <x-field name="treatment" label="خطة العلاج" type="textarea" :value="$record->treatment" span="2" />
  </div>
  <div class="card-head mt"><h3><i class="bi bi-activity"></i> العلامات الحيوية</h3></div>
  <div class="form-grid" style="grid-template-columns:repeat(5,1fr)">
    <x-field name="blood_pressure" label="الضغط" :value="$record->blood_pressure" placeholder="120/80" />
    <x-field name="heart_rate" label="النبض" :value="$record->heart_rate" placeholder="72" />
    <x-field name="temperature" label="الحرارة °C" :value="$record->temperature" placeholder="37" />
    <x-field name="weight" label="الوزن (كجم)" :value="$record->weight" />
    <x-field name="height" label="الطول (سم)" :value="$record->height" />
  </div>
  <div class="form-grid mt"><x-field name="notes" label="ملاحظات" type="textarea" :value="$record->notes" span="2" /></div>
  <div class="form-actions"><a class="btn" href="{{ route('records.index') }}">إلغاء</a><button class="btn primary"><i class="bi bi-check2-circle"></i> حفظ التقرير</button></div>
</form>
<style>@media(max-width:900px){.form-grid[style*="repeat(5"]{grid-template-columns:1fr 1fr!important}}</style>
@endsection
