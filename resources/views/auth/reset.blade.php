<x-auth-shell :title="t('كلمة مرور جديدة')">
      <h2>{{ t('كلمة مرور جديدة') }}</h2>
      <form method="POST" action="{{ route('password.update') }}">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="field"><label for="email">{{ t('البريد الإلكتروني') }}</label><input id="email" type="email" name="email" required style="direction:ltr;text-align:right" value="{{ old('email', $email) }}"></div>
        <div class="field"><label for="password">{{ t('كلمة المرور الجديدة (8 حروف على الأقل)') }}</label><input id="password" type="password" name="password" required style="direction:ltr;text-align:right" minlength="8"></div>
        <div class="field"><label for="password_confirmation">{{ t('تأكيد كلمة المرور') }}</label><input id="password_confirmation" type="password" name="password_confirmation" required style="direction:ltr;text-align:right" ></div>
        <button class="btn primary block">{{ t('حفظ') }}</button>
      </form>
      <p class="muted sm" style="text-align:center;margin-top:14px"><a href="{{ route('login') }}">{{ t('رجوع لتسجيل الدخول') }}</a></p>
</x-auth-shell>
