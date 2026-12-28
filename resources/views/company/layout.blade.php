<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ tx('rtl', 'ltr') }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Turath Med — @yield('title')</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&display=swap" rel="stylesheet">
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
<script>
document.querySelectorAll('input[type=password]').forEach(i => {
  const box = document.createElement('div'), eye = document.createElement('button');
  box.style.position = 'relative'; i.before(box); box.append(i, eye);
  eye.type = 'button'; eye.textContent = '👁'; eye.setAttribute('aria-label', 'show password');
  eye.style.cssText = 'position:absolute;inset-inline-end:10px;top:10px;border:0;background:none;cursor:pointer;font-size:18px';
  eye.onclick = () => { i.type = i.type === 'password' ? 'text' : 'password'; eye.style.opacity = i.type === 'text' ? .5 : 1; };
});
</script>
</body>
</html>
