<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ dir_attr() }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Turath Med — @yield('title')</title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/company.css') }}" rel="stylesheet">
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
