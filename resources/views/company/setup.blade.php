@extends('company.layout')
@section('title', tx('بيانات العيادة', 'Clinic details'))
@section('body')
<form class="form narrow" method="post" action="{{ route('setup.save') }}" enctype="multipart/form-data">@csrf
  <h2>{{ tx('بيانات العيادة', 'Clinic details') }}</h2>
  <input name="clinic_name" value="{{ old('clinic_name') }}" placeholder="{{ tx('اسم العيادة', 'Clinic name') }}" required>
  <select name="clinic_specialty" style="width:100%;padding:12px;margin-bottom:12px;font:inherit">@foreach(config('demos.specialties') as $k => $s)<option value="{{ $k }}">{{ tx($s['name'], ucfirst($k)) }}</option>@endforeach</select>
  <label>{{ tx('لوجو العيادة', 'Clinic logo') }}</label><input type="file" name="logo" accept="image/png,image/jpeg,image/webp">
  <input name="clinic_phone" value="{{ old('clinic_phone') }}" placeholder="{{ tx('رقم العيادة', 'Clinic phone') }}" required>
  <input name="clinic_whatsapp" value="{{ old('clinic_whatsapp') }}" placeholder="{{ tx('رقم الواتساب', 'WhatsApp number') }}" >
  <input name="clinic_address" value="{{ old('clinic_address') }}" placeholder="{{ tx('العنوان', 'Address') }}" >
  <input name="tax_number" value="{{ old('tax_number') }}" placeholder="{{ tx('الرقم الضريبي (إن وجد)', 'Tax number (if any)') }}">
  <button class="btn">{{ tx('دخول السيستم', 'Open the system') }}</button>
</form>
@endsection
