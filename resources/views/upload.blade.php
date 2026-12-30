<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ dir_attr() }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><meta name="referrer" content="no-referrer">
<title>{{ t('رفع التحاليل والأشعة') }}</title>
<link href="{{ asset('css/app.css') }}?v=9" rel="stylesheet">
</head>
<body style="padding:16px">
<div class="card" style="max-width:520px;margin:20px auto">
  <x-languages />
  <h2 style="margin:14px 0 4px">{{ setting('clinic_name') }}</h2>
  <p class="muted">{{ t('رفع التحاليل والأشعة') }} — {{ \Illuminate\Support\Str::before($patient->name.' ', ' ') }}</p>
  @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
  <form method="post" action="{{ route('upload.store', $token) }}" enctype="multipart/form-data">@csrf
    <div class="field"><label>{{ t('النوع') }}</label><select name="kind">@foreach(\App\Models\PatientFile::KINDS as $k => $l)<option value="{{ $k }}">{{ t($l) }}</option>@endforeach</select></div>
    <div class="field"><label>{{ t('الملفات (PDF أو صور، حتى 15 ميجا للملف)') }}</label><input type="file" name="files[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.webp"></div>
    <p><label><input type="checkbox" name="consent" value="1" required> {{ t('أوافق على') }} <a href="{{ route('privacy') }}" target="_blank">{{ t('سياسة الخصوصية') }}</a></label></p>
    <button class="btn primary block">{{ t('رفع') }}</button>
  </form>
</div>
</body>
</html>
