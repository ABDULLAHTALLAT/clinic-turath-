@extends('company.layout')
@section('title', tx('تسجيل الدخول', 'Sign in'))
@section('body')
<form class="form narrow" method="post" action="{{ route('login') }}">@csrf
  <h2>{{ tx('تسجيل الدخول', 'Sign in') }}</h2>
  <input name="email" type="email" value="{{ old('email') }}" placeholder="{{ tx('البريد الإلكتروني', 'Email') }}" required>
  <input name="password" type="password" placeholder="{{ tx('كلمة المرور', 'Password') }}" required>
  <button class="btn">{{ tx('دخول', 'Sign in') }}</button>
</form>
@endsection
