@extends('company.layout')
@section('title', tx('رمز التحقق', 'Verification code'))
@section('body')
<form class="form narrow" method="post" action="{{ route('otp.verify') }}">@csrf
  <h2>{{ tx('رمز التحقق', 'Verification code') }}</h2>
  <p>{{ tx('أرسلنا رمزاً من 6 أرقام إلى', 'We sent a 6-digit code to') }} {{ $email }}</p>
  <input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="4" pattern="[0-9]{4}" dir="ltr" style="text-align:center;font-size:2rem;letter-spacing:.5em" required>
  <button class="btn">{{ tx('تأكيد', 'Verify') }}</button>
</form>
<form method="post" action="{{ route('otp.resend') }}" style="text-align:center">@csrf<button class="btn alt">{{ tx('إعادة إرسال الرمز', 'Resend code') }}</button></form>
@endsection
