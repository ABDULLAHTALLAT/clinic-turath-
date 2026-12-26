@extends('site.base')
@section('body')
<div class="wrap">
  <nav><img src="{{ asset('images/turath-med.png') }}" alt="Turath Med" style="width:210px">
    <div><a href="{{ route('login') }}" style="margin-inline-end:16px">دخول</a><a class="btn" href="{{ route('register') }}">أنشئ حساب</a></div></nav>
  <section class="grid" style="align-items:center">
    <div><h1>موقع لعيادتك، جاهز في دقائق</h1><p style="margin:16px 0 24px">اختار تخصصك وشكل الموقع، واحصل على رابط تشاركه مع مرضاك.</p><a class="btn" href="{{ route('register') }}">ابدأ الآن</a></div>
    <img src="{{ asset('images/turath-med-icon.png') }}" alt="" style="width:min(380px,80%);margin:auto">
  </section>
</div>
<section style="background:#1d2f4a;color:#fff"><div class="wrap"><h2>شوف الديموهات</h2><div class="grid">
@foreach(config('demos.specialties') as $key => $s)
  <div style="border-top:4px solid {{ $s['accent'] }};padding-top:12px"><h3>{{ $s['name'] }}</h3>
  @foreach(config('demos.layouts') as $l => $label)<a href="{{ route('site.preview', [$key, $l]) }}" style="display:block;color:#a9d8c6">{{ $label }}</a>@endforeach</div>
@endforeach
</div></div></section>
@endsection
