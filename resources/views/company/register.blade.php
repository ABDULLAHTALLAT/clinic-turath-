<x-auth-shell :title="tx('إنشاء حساب', 'Create account')">
<h2 style="margin-bottom:18px">{{ tx('إنشاء حساب', 'Create account') }}</h2>
<form method="POST" action="{{ route('register') }}">@csrf
  <div class="field">
    <label for="name">{{ tx('الاسم', 'Name') }}</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
  </div>
  <link href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css" rel="stylesheet">
  <label>{{ tx('اختر الدولة', 'Select country') }}</label>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px">
    @foreach(config('countries') as $code => $c)<label style="display:flex;gap:8px;align-items:center;border:1px solid #cfd8e6;border-radius:10px;padding:8px;cursor:pointer"><input type="radio" name="country" value="{{ $code }}" required @checked(old('country') === $code) style="width:auto;margin:0"><span class="fi fi-{{ strtolower($code) }}"></span>{{ tx($c['ar'], $c['en']) }}</label>@endforeach
  </div>
  <div class="field">
    <label for="phone">{{ tx('رقم التليفون', 'Phone') }}</label>
    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" style="direction:ltr;text-align:right" required>
  </div>
  <div class="field">
    <label for="email">{{ tx('البريد الإلكتروني', 'Email') }}</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" style="direction:ltr;text-align:right" required>
  </div>
  <div class="field">
    <label for="password">{{ tx('كلمة المرور', 'Password') }}</label>
    <input id="password" type="password" name="password" autocomplete="new-password" style="direction:ltr;text-align:right" required>
  </div>
  <div class="field">
    <label for="password_confirmation">{{ tx('تأكيد كلمة المرور', 'Confirm password') }}</label>
    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" style="direction:ltr;text-align:right" required>
  </div>
  <label style="display:flex;gap:8px;align-items:center;margin-bottom:12px"><input type="checkbox" name="privacy" value="1" required style="width:auto;margin:0"> <span>{{ t('أوافق على') }} <a href="{{ route('privacy') }}" target="_blank">{{ t('سياسة الخصوصية') }}</a></span></label>
  <button class="btn primary block" type="submit">{{ tx('أرسل رمز التحقق', 'Send code') }}</button>
</form>
<p class="muted sm" style="text-align:center;margin-top:14px"><a href="{{ route('login') }}">{{ t('تسجيل الدخول') }}</a></p>
</x-auth-shell>
