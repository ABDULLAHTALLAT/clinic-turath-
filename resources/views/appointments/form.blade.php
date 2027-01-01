@extends('layouts.app')
@section('title', $appointment->exists ? t('تعديل موعد') : t('حجز موعد'))
@section('content')
<div class="page-head"><h1>{{ $appointment->exists ? t('تعديل الموعد') : t('حجز موعد جديد') }}</h1><a class="btn" href="{{ route('appointments.index') }}"><i class="bi bi-arrow-right"></i> {{ t('رجوع') }}</a></div>
<form class="card" method="POST" action="{{ $appointment->exists ? route('appointments.update', $appointment) : route('appointments.store') }}">
  @csrf @if($appointment->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="patient_id" :label="t('المريض')" type="select" :options="$patients" :value="$appointment->patient_id" required />
    <x-field name="doctor_id" :label="t('الطبيب')" type="select" :options="$doctors" :value="$appointment->doctor_id" required />
    <x-field name="date" :label="t('التاريخ')" type="date" :value="$appointment->date" required />
    <x-field name="time" :label="t('الساعة')" type="time" :value="substr((string) $appointment->time, 0, 5)" required />
    <x-field name="type" :label="t('نوع الإجراء')" type="select" :options="options(config('clinic.types'))" :value="$appointment->type" required />
    <x-field name="status" :label="t('الحالة')" type="select" :options="collect(config('clinic.status'))->map(fn($s)=>t($s[0]))->all()" :value="$appointment->status" required />
    <x-field name="fee" :label="t('سعر الكشف (اتركه فارغاً لسعر الطبيب)')" type="number" step="0.001" min="0" :value="$appointment->exists ? $appointment->fee : null" />
    <div class="field"></div>
    <x-field name="notes" :label="t('ملاحظات')" type="textarea" :value="$appointment->notes" span="2" />
  </div>
  <div id="staff-clock" style="margin:8px 0 16px"></div>
  <div class="form-actions"><a class="btn" href="{{ route('appointments.index') }}">{{ t('إلغاء') }}</a><button class="btn primary"><i class="bi bi-check2-circle"></i> {{ t('حفظ الموعد') }}</button></div>
</form>
@endsection
@push('scripts')
<link rel="stylesheet" href="{{ asset('css/clock.css') }}?v=1">
<script src="{{ asset('js/clock.js') }}?v=1"></script>
<script>
(() => {
  const box = document.getElementById('staff-clock'), date = document.querySelector('[name=date]'), time = document.querySelector('[name=time]');
  const url = @js(route('appointments.slots')), L = @js(['am' => t('صباحاً'), 'pm' => t('مساءً'), 'pick' => t('اختر الساعة'), 'none' => t('لا توجد مواعيد متاحة في هذا اليوم')]);
  date.min = @js(today()->toDateString()); date.max = @js(\App\Support\Booking::lastDay()->toDateString());
  @if($appointment->exists) date.removeAttribute('min'); @endif
  let asked = 0;
  async function load() {
    box.replaceChildren(); box.className = '';
    if (!date.value) return;
    const me = ++asked, r = await fetch(url + '?date=' + date.value, { headers: { Accept: 'application/json' } });
    if (r.ok && me === asked) TmClock(box, (await r.json()).slots, t => time.value = t, L);
  }
  date.addEventListener('change', load); load();
})();
</script>
@endpush
