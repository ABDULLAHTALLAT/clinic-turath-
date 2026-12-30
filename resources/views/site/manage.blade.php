@extends('layouts.app')
@section('title', t('تصميم موقع العيادة'))
@section('content')
<h2>{{ t('اختر تصميم موقع عيادتك') }}</h2>
@if($site)<p>{{ t('التصميم الحالي منشور على') }} <a href="{{ $site ? route('site.show', $site->slug) : '' }}" target="_blank">{{ $site ? route('site.show', $site->slug) : '' }}</a></p>@endif
@if(!$templates)<p>{{ t('قوالب الديمو غير مركبة. شغّل:') }} <code dir="ltr">php artisan demos:install</code></p>@endif
@php
  $all = array_map(fn ($t) => [$t['id'], $t['name'], route('site.template', $t['id'])], array_values($templates));
  foreach (config('demos.layouts') as $k => $label) $all[] = [$k, $label, route('site.preview', ['dental', $k])];
@endphp
<form method="post" action="{{ route('site.save') }}">@csrf
  <p>{{ t('التخصص (للتصميمات الثلاثة الأخيرة فقط):') }}
    <select name="specialty">@foreach(config('demos.specialties') as $k => $s)<option value="{{ $k }}" @selected($site?->specialty === $k)>{{ $s['name'] }}</option>@endforeach</select></p>
  <div style="display:grid;gap:16px;grid-template-columns:repeat(auto-fill,minmax(230px,1fr))">
    @foreach($all as [$id, $name, $url])
      <div style="border:2px solid {{ $site?->layout === $id ? '#74b9a0' : '#d5dde6' }};border-radius:12px;overflow:hidden">
        <img src="{{ asset('images/thumbs/'.$id.'.jpg') }}" alt="{{ $name }}" loading="lazy" onerror="this.style.visibility='hidden'" style="width:100%;height:200px;object-fit:cover;object-position:top;display:block">
        <div style="padding:10px;display:flex;justify-content:space-between;align-items:center;gap:8px"><a href="{{ $url }}" target="_blank">{{ $name }}</a>
          <button name="layout" value="{{ $id }}" style="cursor:pointer;background:#1d2f4a;color:#fff;border:0;border-radius:8px;padding:6px 14px">{{ $site?->layout === $id ? t('المختار') : t('اختيار') }}</button></div>
      </div>
    @endforeach
  </div>
</form>
@endsection
