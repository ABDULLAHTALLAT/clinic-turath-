@extends('layouts.app')
@section('title', $appointment->exists ? 'تعديل موعد' : 'حجز موعد')
@section('content')
<div class="page-head"><h1>{{ $appointment->exists ? 'تعديل الموعد' : 'حجز موعد جديد' }}</h1><a class="btn" href="{{ route('appointments.index') }}"><i class="bi bi-arrow-right"></i> رجوع</a></div>
<form class="card" method="POST" action="{{ $appointment->exists ? route('appointments.update', $appointment) : route('appointments.store') }}">
  @csrf @if($appointment->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="patient_id" label="المريض" type="select" :options="$patients" :value="$appointment->patient_id" required />
    <x-field name="doctor_id" label="الطبيب" type="select" :options="$doctors" :value="$appointment->doctor_id" required />
    <x-field name="date" label="التاريخ" type="date" :value="$appointment->date" required />
    <x-field name="time" label="الساعة" type="time" :value="substr((string) $appointment->time, 0, 5)" required />
    <x-field name="type" label="نوع الإجراء" type="select" :options="array_combine(config('clinic.types'), config('clinic.types'))" :value="$appointment->type" required />
    <x-field name="status" label="الحالة" type="select" :options="collect(config('clinic.status'))->map(fn($s)=>$s[0])->all()" :value="$appointment->status" required />
    <x-field name="fee" label="سعر الكشف (اتركه فارغاً لسعر الطبيب)" type="number" step="0.001" min="0" :value="$appointment->exists ? $appointment->fee : null" />
    <div class="field"></div>
    <x-field name="notes" label="ملاحظات" type="textarea" :value="$appointment->notes" span="2" />
  </div>
  <div class="form-actions"><a class="btn" href="{{ route('appointments.index') }}">إلغاء</a><button class="btn primary"><i class="bi bi-check2-circle"></i> حفظ الموعد</button></div>
</form>
@endsection
