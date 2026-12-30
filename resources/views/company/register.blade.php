@extends('company.layout')
@section('title', tx('إنشاء حساب', 'Create account'))
@section('body')
<form class="form narrow" method="post" action="{{ route('register') }}">@csrf
  <h2>{{ tx('إنشاء حساب', 'Create account') }}</h2>
  <input name="name" value="{{ old('name') }}" placeholder="{{ tx('الاسم', 'Name') }}" required>
  <select name="country" required style="width:100%;padding:12px;margin-bottom:12px;font:inherit">
    <option value="">{{ tx('اختر الدولة', 'Select country') }}</option>
    @foreach(config('countries') as $code => $c)<option value="{{ $code }}" @selected(old('country') === $code)>{{ tx($c['ar'], $c['en']) }} (+{{ $c['dial'] }})</option>@endforeach
  </select>
  <input name="phone" value="{{ old('phone') }}" placeholder="{{ tx('رقم التليفون', 'Phone') }}" required>
  <input name="email" type="email" value="{{ old('email') }}" placeholder="{{ tx('البريد الإلكتروني', 'Email') }}" required>
  <input name="password" type="password" placeholder="{{ tx('كلمة المرور', 'Password') }}" required>
  <input name="password_confirmation" type="password" placeholder="{{ tx('تأكيد كلمة المرور', 'Confirm password') }}" required>
  <button class="btn">{{ tx('أرسل رمز التحقق', 'Send code') }}</button>
</form>
@endsection
