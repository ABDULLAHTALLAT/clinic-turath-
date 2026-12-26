@extends('layouts.app')
@section('title', 'تصميم موقع العيادة')
@section('content')
<h2>اختر تصميم موقع عيادتك</h2>
@if($site)<p>التصميم الحالي منشور على <a href="{{ url('/') }}" target="_blank">{{ url('/') }}</a></p>@endif
@if(!$templates)<p>قوالب الديمو غير مركبة. شغّل: <code dir="ltr">php artisan demos:install</code></p>@endif
@php
  $all = array_map(fn ($t) => [$t['id'], $t['name'], route('site.template', $t['id'])], array_values($templates));
  foreach (config('demos.layouts') as $k => $label) $all[] = [$k, $label, route('site.preview', ['dental', $k])];
@endphp
<form method="post" action="{{ route('site.save') }}">@csrf
  <p>التخصص (للتصميمات الثلاثة الأخيرة فقط):
    <select name="specialty">@foreach(config('demos.specialties') as $k => $s)<option value="{{ $k }}" @selected($site?->specialty === $k)>{{ $s['name'] }}</option>@endforeach</select></p>
  <div style="display:grid;gap:16px;grid-template-columns:repeat(auto-fill,minmax(230px,1fr))">
    @foreach($all as [$id, $name, $url])
      <div style="border:2px solid {{ $site?->layout === $id ? '#74b9a0' : '#d5dde6' }};border-radius:12px;overflow:hidden">
        <div style="height:220px;overflow:hidden;position:relative;direction:ltr"><iframe src="{{ $url }}" loading="lazy" tabindex="-1" title="{{ $name }}" style="position:absolute;left:0;top:0;width:400%;height:880px;border:0;transform:scale(.25);transform-origin:0 0;pointer-events:none"></iframe></div>
        <div style="padding:10px;display:flex;justify-content:space-between;align-items:center;gap:8px"><a href="{{ $url }}" target="_blank">{{ $name }}</a>
          <button name="layout" value="{{ $id }}" style="cursor:pointer;background:#1d2f4a;color:#fff;border:0;border-radius:8px;padding:6px 14px">{{ $site?->layout === $id ? 'المختار' : 'اختيار' }}</button></div>
      </div>
    @endforeach
  </div>
</form>
@endsection
