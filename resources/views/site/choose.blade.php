@extends('site.base')
@section('body')
<div class="wrap" style="max-width:640px;padding:24px 0">
  <nav><img src="{{ asset('images/turath-med.png') }}" alt="Turath Med" style="width:180px">
    @if(auth()->user()->role === 'client')<form method="post" action="{{ route('logout') }}">@csrf<button class="btn">{{ t('خروج') }}</button></form>
    @else<a class="btn" href="{{ route('dashboard') }}">{{ t('لوحة الإدارة') }}</a>@endif</nav>
  <h2>{{ t('موقع عيادتك') }}</h2>
  @if(session('success'))<p>{{ session('success') }}</p>@endif
  @if($errors->any())<p style="color:#b00020">{{ $errors->first() }}</p>@endif
  @if($site)<p style="margin-bottom:16px">{{ t('رابط موقعك:') }} <a href="{{ route('site.show', $site->slug) }}" target="_blank" style="color:#1c6b52;font-weight:800;word-break:break-all">{{ route('site.show', $site->slug) }}</a></p>@endif
  <p>{{ t('اكتب الهاتف بالمفتاح الدولي، مثال: 971501234567') }}</p>
  <form method="post" action="{{ route('site.save') }}">@csrf
    <input name="name" placeholder="{{ t('اسم العيادة') }}" value="{{ old('name', $site?->name) }}" required>
    <input name="phone" placeholder="{{ t('الهاتف') }}" value="{{ old('phone', $site?->phone) }}">
    <input name="address" placeholder="{{ t('العنوان') }}" value="{{ old('address', $site?->address) }}">
    <select name="specialty" id="sp">@foreach(config('demos.specialties') as $k => $s)<option value="{{ $k }}" @selected(old('specialty', $site?->specialty) === $k)>{{ $s['name'] }}</option>@endforeach</select>
    <select name="layout" id="ly">@foreach(config('demos.layouts') as $k => $label)<option value="{{ $k }}" @selected(old('layout', $site?->layout) === $k)>{{ $label }}</option>@endforeach @foreach($templates as $k => $t)<option value="{{ $k }}" @selected(old('layout', $site?->layout) === $k)>{{ $t['name'] }}</option>@endforeach</select>
    <button class="btn">{{ t('حفظ الموقع') }}</button>
    <button type="button" class="btn" onclick="window.open(@js(array_map(fn ($t) => route('site.template', $t['id']), $templates))[ly.value] ?? '{{ url('demo') }}/'+sp.value+'/'+ly.value)">{{ t('معاينة') }}</button>
  </form>
  @if($bookings->count())<h2 style="margin-top:32px">{{ t('طلبات الحجز') }}</h2>
    @foreach($bookings as $b)<p style="border-bottom:1px solid #d5dde6;padding:8px 0">{{ $b->date }}: {{ $b->name }}{{ t('،') }} <a href="tel:{{ $b->phone }}">{{ $b->phone }}</a> {{ $b->note }}</p>@endforeach
  @endif
</div>
@endsection
