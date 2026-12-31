<x-auth-shell :title="tx('إنشاء حساب', 'Create account')" :wide="true">
<h2 style="margin-bottom:18px">{{ tx('إنشاء حساب', 'Create account') }}</h2>
<form method="POST" action="{{ route('register') }}">@csrf
  <div class="two">
  <div class="field span2">
    <label for="name">{{ tx('الاسم', 'Name') }}</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
  </div>
  <fieldset class="pick span2">
    <legend>{{ tx('اختر الدولة', 'Select country') }}</legend>
    <div class="pick-grid">
      @foreach(config('countries') as $code => $c)<label><input type="radio" name="country" value="{{ $code }}" required @checked(old('country') === $code)><span class="fi fi-{{ strtolower($code) }}"></span>{{ tx($c['ar'], $c['en']) }}</label>@endforeach
    </div>
  </fieldset>
  <div class="span2"><x-pick-languages :selected="old('languages', [app()->getLocale()])" /></div>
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
  </div>
  <label class="agree"><input type="checkbox" name="privacy" value="1" required> <span>{{ t('أوافق على') }} <a href="{{ route('privacy') }}" target="_blank">{{ t('سياسة الخصوصية') }}</a></span></label>
  <button class="btn primary block" type="submit">{{ tx('أرسل رمز التحقق', 'Send code') }}</button>
</form>
<p class="muted sm" style="text-align:center;margin-top:14px"><a href="{{ route('login') }}">{{ t('تسجيل الدخول') }}</a></p>
</x-auth-shell>
