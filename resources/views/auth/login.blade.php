<x-auth-shell :title="t('تسجيل الدخول')">
      <h2>{{ t('أهلاً بعودتك') }}</h2>
      <p class="sub">{{ t('سجّل دخولك لإدارة') }} {{ t('عيادتك') }} {{ t('بكل سهولة') }}</p>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field">
          <label for="email">{{ t('البريد الإلكتروني') }}</label>
          <div class="input-ico"><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@clinic.com" style="direction:ltr;text-align:right"></div>
          @error('email')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div class="field">
          <label for="password">{{ t('كلمة المرور') }}</label>
          <div class="input-ico"><input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" style="direction:ltr;text-align:right"></div>
        </div>
        <div class="login-row"><label><input type="checkbox" name="remember" value="1"> {{ t('تذكرني') }}</label><a class="sm" href="{{ route('password.request') }}">{{ t('نسيت كلمة المرور؟') }}</a></div>
        <button class="btn primary block" type="submit">{{ t('تسجيل الدخول') }}</button>
      </form>
      <p class="muted sm" style="text-align:center;margin-top:14px">{{ t('ليس لديك حساب؟') }} <a href="{{ route('register') }}">{{ t('إنشاء حساب') }}</a></p>
</x-auth-shell>
