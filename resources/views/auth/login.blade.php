<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>تسجيل الدخول — {{ 'Turath Med' }}</title>
<link rel="icon" href="{{ asset('images/icon.png') }}">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}?v=1" rel="stylesheet">
</head>
<body class="login-body">
<div class="login">
  <section class="login-form">
    <div class="login-card">
      <img class="logo" src="{{ asset('images/logo.png') }}" alt="TurathCode">
      <h2>أهلاً بعودتك 👋</h2>
      <p class="sub">سجّل دخولك لإدارة {{ 'عيادتك' }} بكل سهولة</p>

      @if(session('success'))<p style="color:#15803d">{{ session('success') }}</p>@endif
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field">
          <label for="email">البريد الإلكتروني</label>
          <div class="input-ico"><i class="bi bi-envelope l"></i><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@clinic.com" style="direction:ltr;text-align:right"></div>
          @error('email')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div class="field">
          <label for="password">كلمة المرور</label>
          <div class="input-ico"><i class="bi bi-lock l"></i><input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" style="direction:ltr;text-align:right">
            <button type="button" class="eye" data-eye="password" aria-label="إظهار كلمة المرور"><i class="bi bi-eye"></i></button></div>
        </div>
        <div class="login-row"><label><input type="checkbox" name="remember" value="1"> تذكرني</label><a class="sm" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a></div>
        <button class="btn primary block" type="submit"><i class="bi bi-box-arrow-in-left"></i> تسجيل الدخول</button>
      </form>
      <p class="muted sm" style="text-align:center;margin-top:14px">ليس لديك حساب؟ <a href="{{ route('register') }}">إنشاء حساب</a></p>
    </div>
  </section>

  <section class="login-art">
    <img src="{{ asset('images/logo-light.png') }}" alt="">
    <div>
      <h1>إدارة عيادتك<br>بذكاء وسهولة</h1>
      <p>مرضى، مواعيد، وصفات طبية، فواتير ومخزون — كل شيء في مكان واحد وبسرعة عالية.</p>
      <div class="feat">
        <div><i class="bi bi-people-fill"></i> ملفات المرضى</div>
        <div><i class="bi bi-calendar2-check-fill"></i> حجز المواعيد</div>
        <div><i class="bi bi-capsule-pill"></i> الوصفات الطبية</div>
        <div><i class="bi bi-graph-up-arrow"></i> تقارير وإحصائيات</div>
      </div>
    </div>
    <small style="opacity:.7">TurathCode © {{ date('Y') }}</small>
  </section>
</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
