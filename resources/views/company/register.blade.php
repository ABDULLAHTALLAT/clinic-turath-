@extends('company.layout')
@section('title', tx('إنشاء حساب', 'Create account'))
@section('body')
<form class="form narrow" method="post" action="{{ route('register') }}">@csrf
  <h2>{{ tx('إنشاء حساب', 'Create account') }}</h2>
  <input name="name" value="{{ old('name') }}" placeholder="{{ tx('الاسم', 'Name') }}" required>
  <link href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css" rel="stylesheet">
  <label>{{ tx('اختر الدولة', 'Select country') }}</label>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px">
    @foreach(config('countries') as $code => $c)<label style="display:flex;gap:8px;align-items:center;border:1px solid #cfd8e6;border-radius:10px;padding:8px;cursor:pointer"><input type="radio" name="country" value="{{ $code }}" required @checked(old('country') === $code) style="width:auto;margin:0"><span class="fi fi-{{ strtolower($code) }}"></span>{{ tx($c['ar'], $c['en']) }}</label>@endforeach
  </div>
  <input name="phone" value="{{ old('phone') }}" placeholder="{{ tx('رقم التليفون', 'Phone') }}" required>
  <input name="email" type="email" value="{{ old('email') }}" placeholder="{{ tx('البريد الإلكتروني', 'Email') }}" required>
  <input name="password" type="password" placeholder="{{ tx('كلمة المرور', 'Password') }}" required>
  <input name="password_confirmation" type="password" placeholder="{{ tx('تأكيد كلمة المرور', 'Confirm password') }}" required>
  <label style="display:flex;gap:8px;align-items:center;margin-bottom:12px"><input type="checkbox" name="privacy" value="1" required style="width:auto;margin:0"> <span>{{ t('أوافق على') }} <a href="{{ route('privacy') }}" target="_blank">{{ t('سياسة الخصوصية') }}</a></span></label>
  <button class="btn">{{ tx('أرسل رمز التحقق', 'Send code') }}</button>
</form>
@endsection
