@props(['title', 'wide' => false])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ dir_attr() }}" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title }} — Turath Med</title>
<link rel="icon" href="{{ asset('images/icon.png') }}">
<link href="{{ asset('vendor/fonts.css') }}" rel="stylesheet">
<link href="{{ asset('css/app.css') }}?v=9" rel="stylesheet">
<link href="{{ asset('css/ui.css') }}?v=2" rel="stylesheet">
</head>
<body class="login-body">
<div class="login">
  <section class="login-form">
    <div @class(['login-card', 'wide' => $wide])>
      <div class="auth-top"><img class="logo" src="{{ asset('images/logo.png') }}" alt="TurathCode"><x-languages /></div>
      @if(session('success'))<p style="color:#15803d">{{ session('success') }}</p>@endif
      @if($errors->any())<p style="color:#b91c1c">{{ $errors->first() }}</p>@endif
      {{ $slot }}
      <p class="muted sm" style="text-align:center"><a href="{{ route('privacy') }}">{{ t('سياسة الخصوصية') }}</a></p>
    </div>
  </section>

  <section class="login-art">
    <img src="{{ asset('images/logo-light.png') }}" alt="">
    <div>
      <h1>{{ t('إدارة عيادتك') }}<br>{{ t('بذكاء وسهولة') }}</h1>
      <p>{{ t('مرضى، مواعيد، وصفات طبية، فواتير ومخزون — كل شيء في مكان واحد وبسرعة عالية.') }}</p>
      <div class="feat">
        <div>{{ t('ملفات المرضى') }}</div>
        <div>{{ t('حجز المواعيد') }}</div>
        <div>{{ t('الوصفات الطبية') }}</div>
        <div>{{ t('تقارير وإحصائيات') }}</div>
      </div>
    </div>
    <small style="opacity:.7">TurathCode © {{ date('Y') }}</small>
  </section>
</div>
</body>
</html>
