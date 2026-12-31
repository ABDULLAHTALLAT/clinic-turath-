<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ dir_attr() }}" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><meta name="referrer" content="no-referrer">
<title>{{ t('رفع نتيجة تحليل') }}</title>
<link href="{{ asset('vendor/fonts.css') }}" rel="stylesheet">
<link href="{{ asset('css/app.css') }}?v=9" rel="stylesheet">
<link href="{{ asset('css/ui.css') }}?v=5" rel="stylesheet">
</head>
<body class="login-body">
<div class="login-form" style="min-height:100vh">
  <div class="login-card">
    <div class="auth-top"><img class="logo" src="{{ asset('images/logo.png') }}" alt=""><x-languages /></div>
    <h2>{{ t('رفع نتيجة تحليل') }}</h2>
    <p class="sub">{{ setting('clinic_name', 'Turath Med') }} — {{ $lab->name }}</p>
    @if(session('success'))<p style="color:#15803d;font-weight:700">{{ session('success') }}</p>@endif
    @if($errors->any())<p style="color:#b91c1c;font-weight:700">{{ $errors->first() }}</p>@endif
    <form method="post" action="{{ route('lab.store', $token) }}" enctype="multipart/form-data">
      <div class="field"><label for="phone">{{ t('موبايل المريض') }}</label><input id="phone" name="phone" type="tel" required value="{{ old('phone') }}" class="ltr"></div>
      <div class="field"><label for="name">{{ t('اسم المريض (اختياري)') }}</label><input id="name" name="name" value="{{ old('name') }}"></div>
      <div class="field"><label for="kind">{{ t('النوع') }}</label><select id="kind" name="kind" style="width:100%">@foreach(\App\Models\PatientFile::KINDS as $k => $l)<option value="{{ $k }}">{{ t($l) }}</option>@endforeach</select></div>
      <div class="field"><label for="files">{{ t('ملف النتيجة (PDF أو صورة)') }}</label><input id="files" type="file" name="files[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.webp"></div>
      <button class="btn primary block">{{ t('إرسال النتيجة') }}</button>
    </form>
  </div>
</div>
</body>
</html>
