@extends('site.base')
@section('body')
<form method="post" action="{{ route('register') }}" class="wrap" style="max-width:420px;padding:40px 0">@csrf
  <a href="{{ route('home') }}"><img src="{{ asset('images/turath-med.png') }}" alt="Turath Med" style="width:220px"></a>
  <h2>إنشاء حساب</h2>
  @if($errors->any())<p style="color:#b00020">{{ $errors->first() }}</p>@endif
  <input name="name" placeholder="الاسم" value="{{ old('name') }}" required>
  <input name="email" type="email" placeholder="البريد الإلكتروني" value="{{ old('email') }}" required>
  <input name="password" type="password" placeholder="كلمة المرور (8 أحرف على الأقل)" required>
  <input name="password_confirmation" type="password" placeholder="تأكيد كلمة المرور" required>
  <button class="btn">أنشئ الحساب</button>
</form>
@endsection
