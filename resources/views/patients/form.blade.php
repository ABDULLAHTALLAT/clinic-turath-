@extends('layouts.app')
@section('title', $patient->exists ? 'تعديل مريض' : 'مريض جديد')
@section('content')
<div class="page-head"><div><h1>{{ $patient->exists ? 'تعديل بيانات المريض' : 'إضافة مريض جديد' }}</h1></div><a class="btn" href="{{ url()->previous() }}"><i class="bi bi-arrow-right"></i> رجوع</a></div>
<form class="card" method="POST" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
  @csrf @if($patient->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="name" label="الاسم بالكامل" :value="$patient->name" required />
    <x-field name="phone" label="رقم الهاتف" :value="$patient->phone" />
    <x-field name="gender" label="النوع" type="select" :options="['male'=>'ذكر','female'=>'أنثى']" :value="$patient->gender ?: 'male'" required />
    <x-field name="birth_date" label="تاريخ الميلاد" type="date" :value="$patient->birth_date" />
    <x-field name="blood_type" label="فصيلة الدم" type="select" :options="array_combine(config('clinic.blood'), config('clinic.blood'))" :value="$patient->blood_type" />
    <x-field name="email" label="البريد الإلكتروني" type="email" :value="$patient->email" />
    <x-field name="address" label="العنوان" :value="$patient->address" />
    <x-field name="emergency_contact" label="رقم للطوارئ" :value="$patient->emergency_contact" />
    <x-field name="allergies" label="الحساسية" type="textarea" :value="$patient->allergies" span="2" placeholder="مثال: حساسية من البنسلين" />
    <x-field name="chronic_diseases" label="الأمراض المزمنة" type="textarea" :value="$patient->chronic_diseases" span="2" />
    <x-field name="notes" label="ملاحظات" type="textarea" :value="$patient->notes" span="2" />
  </div>
  <div class="form-actions"><a class="btn" href="{{ route('patients.index') }}">إلغاء</a><button class="btn primary"><i class="bi bi-check2-circle"></i> حفظ</button></div>
</form>
@endsection
