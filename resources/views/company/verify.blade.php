<x-auth-shell :title="tx('رمز التحقق', 'Verification code')">
<h2>{{ tx('رمز التحقق', 'Verification code') }}</h2>
<p class="sub">{{ tx('أرسلنا رمزاً من 4 أرقام إلى', 'We sent a 4-digit code to') }} {{ $email }}</p>
<form method="POST" action="{{ route('otp.verify') }}">@csrf
  <div class="field"><input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="4" pattern="[0-9]{4}" dir="ltr" style="text-align:center;font-size:2rem;letter-spacing:.5em" required></div>
  <button class="btn primary block">{{ tx('تأكيد', 'Verify') }}</button>
</form>
<form method="POST" action="{{ route('otp.resend') }}" style="margin-top:12px">@csrf<button class="btn block">{{ tx('إعادة إرسال الرمز', 'Resend code') }}</button></form>
</x-auth-shell>
