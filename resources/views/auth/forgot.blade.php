<x-auth-shell :title="t('نسيت كلمة المرور')">
      <h2>{{ t('نسيت كلمة المرور') }}</h2>
      <p class="sub">{{ t('اكتب بريدك وسنرسل لك رابط تغيير كلمة المرور.') }}</p>
      <form method="POST" action="{{ route('password.email') }}">@csrf
        <div class="field"><label for="email">{{ t('البريد الإلكتروني') }}</label><input id="email" type="email" name="email" required style="direction:ltr;text-align:right" ></div>
        <button class="btn primary block">{{ t('إرسال الرابط') }}</button>
      </form>
      <p class="muted sm" style="text-align:center;margin-top:14px"><a href="{{ route('login') }}">{{ t('رجوع لتسجيل الدخول') }}</a></p>
</x-auth-shell>
