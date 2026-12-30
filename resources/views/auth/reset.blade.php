<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ dir_attr() }}" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ t('كلمة مرور جديدة') }} — Turath Med</title>
<link rel="icon" href="{{ asset('images/icon.png') }}">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}?v=1" rel="stylesheet">
</head>
<body class="login-body">
<div class="login">
  <section class="login-form">
    <div class="login-card">
      <x-languages />
      <img class="logo" src="{{ asset('images/logo.png') }}" alt="TurathCode">
      <h2>{{ t('كلمة مرور جديدة') }}</h2>
      @if(session('success'))<p style="color:#15803d">{{ session('success') }}</p>@endif
      @if($errors->any())<p style="color:#b91c1c">{{ $errors->first() }}</p>@endif
      <form method="POST" action="{{ route('password.update') }}">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="field"><label for="email">{{ t('البريد الإلكتروني') }}</label><input id="email" type="email" name="email" required style="direction:ltr;text-align:right" value="{{ old('email', $email) }}"></div>
        <div class="field"><label for="password">{{ t('كلمة المرور الجديدة (8 حروف على الأقل)') }}</label><input id="password" type="password" name="password" required style="direction:ltr;text-align:right" minlength="8"></div>
        <div class="field"><label for="password_confirmation">{{ t('تأكيد كلمة المرور') }}</label><input id="password_confirmation" type="password" name="password_confirmation" required style="direction:ltr;text-align:right" ></div>
        <button class="btn primary block">{{ t('حفظ') }}</button>
      </form>
      <p class="muted sm" style="text-align:center;margin-top:14px"><a href="{{ route('login') }}">{{ t('رجوع لتسجيل الدخول') }}</a></p>
    </div>
    <p class="muted sm" style="text-align:center"><a href="{{ route('privacy') }}">{{ t('سياسة الخصوصية') }}</a></p>
  </section>
  <section class="login-art"><img src="{{ asset('images/logo-light.png') }}" alt=""><div><h1>{{ t('إدارة عيادتك') }}<br>{{ t('بذكاء وسهولة') }}</h1></div><small style="opacity:.7">TurathCode © {{ date('Y') }}</small></section>
</div>
</body>
</html>
