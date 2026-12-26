@extends('site.base')
@section('body')
<div class="wrap" style="max-width:640px;padding:24px 0">
  <nav><img src="{{ asset('images/turath-med.png') }}" alt="Turath Med" style="width:180px">
    @if(auth()->user()->role === 'client')<form method="post" action="{{ route('logout') }}">@csrf<button class="btn">خروج</button></form>
    @else<a class="btn" href="{{ route('dashboard') }}">لوحة الإدارة</a>@endif</nav>
  <h2>موقع عيادتك</h2>
  @if(session('success'))<p>{{ session('success') }}</p>@endif
  @if($errors->any())<p style="color:#b00020">{{ $errors->first() }}</p>@endif
  @if($site)<p style="margin-bottom:16px">رابط موقعك: <a href="{{ route('site.show', $site->slug) }}" target="_blank" style="color:#1c6b52;font-weight:800;word-break:break-all">{{ route('site.show', $site->slug) }}</a></p>@endif
  <p>اكتب الهاتف بالمفتاح الدولي، مثال: 971501234567</p>
  <form method="post" action="{{ route('site.save') }}">@csrf
    <input name="name" placeholder="اسم العيادة" value="{{ old('name', $site?->name) }}" required>
    <input name="phone" placeholder="الهاتف" value="{{ old('phone', $site?->phone) }}">
    <input name="address" placeholder="العنوان" value="{{ old('address', $site?->address) }}">
    <select name="specialty" id="sp">@foreach(config('demos.specialties') as $k => $s)<option value="{{ $k }}" @selected(old('specialty', $site?->specialty) === $k)>{{ $s['name'] }}</option>@endforeach</select>
    <select name="layout" id="ly">@foreach(config('demos.layouts') as $k => $label)<option value="{{ $k }}" @selected(old('layout', $site?->layout) === $k)>{{ $label }}</option>@endforeach @foreach($templates as $k => $t)<option value="{{ $k }}" @selected(old('layout', $site?->layout) === $k)>{{ $t['name'] }}</option>@endforeach</select>
    <fieldset style="border:0;padding:0;margin-bottom:12px"><legend>لغات الموقع (أول لغة هي الافتراضية)</legend>
      @foreach(['ar' => 'العربية', 'en' => 'English', 'tr' => 'Türkçe', 'fr' => 'Français'] as $code => $label)
        <label style="margin-inline-end:16px"><input type="checkbox" name="languages[]" value="{{ $code }}" style="width:auto" @checked(in_array($code, old('languages', explode(',', $site?->languages ?? 'ar'))))> {{ $label }}</label>
      @endforeach
    </fieldset>
    <button class="btn">حفظ الموقع</button>
    <button type="button" class="btn" onclick="window.open(@js(array_map(fn ($t) => route('site.template', $t['id']), $templates))[ly.value] ?? '{{ url('demo') }}/'+sp.value+'/'+ly.value)">معاينة</button>
  </form>
  @if($bookings->count())<h2 style="margin-top:32px">طلبات الحجز</h2>
    @foreach($bookings as $b)<p style="border-bottom:1px solid #d5dde6;padding:8px 0">{{ $b->date }}: {{ $b->name }}، <a href="tel:{{ $b->phone }}">{{ $b->phone }}</a> {{ $b->note }}</p>@endforeach
  @endif
</div>
@endsection
