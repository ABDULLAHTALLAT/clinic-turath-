<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ dir_attr() }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Turath Med — @yield('title')</title>
<link href="{{ asset('vendor/fonts.css') }}" rel="stylesheet">
<link href="{{ asset('css/company.css') }}" rel="stylesheet">
<link href="{{ asset('css/ui.css') }}?v=5" rel="stylesheet">
<link href="{{ asset('css/responsive.css') }}?v=1" rel="stylesheet">
</head>
<body>
@include('company.header')
<main class="wrap">
  @if(session('success'))<p class="flash">{{ session('success') }}</p>@endif
  @if($errors->any())<p class="flash err">{{ $errors->first() }}</p>@endif
</main>
@yield('body')
@include('company.footer')
</body>
</html>
