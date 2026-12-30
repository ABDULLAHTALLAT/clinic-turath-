@extends('layouts.app')
@section('title', $doctor->exists ? 'تعديل طبيب' : 'طبيب جديد')
@section('content')
<div class="page-head"><h1>{{ $doctor->exists ? 'تعديل بيانات الطبيب' : 'إضافة طبيب' }}</h1><a class="btn" href="{{ route('doctors.index') }}"><i class="bi bi-arrow-right"></i> رجوع</a></div>
<form class="card" method="POST" action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}">
  @csrf @if($doctor->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="name" label="اسم الطبيب" :value="$doctor->name" required />
    <x-field name="specialty" label="التخصص" :value="$doctor->specialty" />
    <x-field name="phone" label="الهاتف" :value="$doctor->phone" />
    <x-field name="email" label="البريد الإلكتروني" type="email" :value="$doctor->email" />
    <x-field name="fee" label="سعر الكشف" type="number" step="0.001" min="0" :value="$doctor->fee ?? 0" required />
    <div class="field"></div>
    <x-field name="start_time" label="بداية الدوام" type="time" :value="$doctor->start_time ?? '09:00'" required />
    <x-field name="end_time" label="نهاية الدوام" type="time" :value="$doctor->end_time ?? '17:00'" required />
    <div class="field span2"><label>أيام العمل</label><div class="checks">
      @foreach(config('clinic.days') as $k => $name)<label><input type="checkbox" name="work_days[]" value="{{ $k }}" @checked(in_array((string)$k, array_map('strval', old('work_days', $doctor->work_days ?? []))))> {{ $name }}</label>@endforeach</div></div>
    <x-field name="bio" label="نبذة عن الطبيب" type="textarea" :value="$doctor->bio" span="2" />
    <div class="field span2"><div class="checks"><label><input type="checkbox" name="active" value="1" @checked(old('active', $doctor->active ?? true))> طبيب نشط (يظهر في الحجز)</label></div></div>
  </div>
  <div class="form-actions"><a class="btn" href="{{ route('doctors.index') }}">إلغاء</a><button class="btn primary"><i class="bi bi-check2-circle"></i> حفظ</button></div>
</form>
@endsection
