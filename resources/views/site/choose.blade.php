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
  <form method="post" action="{{ route('site.save') }}">@csrf
    <input name="name" placeholder="اسم العيادة" value="{{ old('name', $site?->name) }}" required>
    <input name="phone" placeholder="الهاتف" value="{{ old('phone', $site?->phone) }}">
    <input name="address" placeholder="العنوان" value="{{ old('address', $site?->address) }}">
    <select name="specialty" id="sp">@foreach(config('demos.specialties') as $k => $s)<option value="{{ $k }}" @selected(old('specialty', $site?->specialty) === $k)>{{ $s['name'] }}</option>@endforeach</select>
    <select name="layout" id="ly">@foreach(config('demos.layouts') as $k => $label)<option value="{{ $k }}" @selected(old('layout', $site?->layout) === $k)>{{ $label }}</option>@endforeach @foreach($templates as $k => $t)<option value="{{ $k }}" @selected(old('layout', $site?->layout) === $k)>{{ $t['name'] }}</option>@endforeach</select>
    <button class="btn">حفظ الموقع</button>
    <button type="button" class="btn" onclick="window.open(@js(array_map(fn ($t) => asset($t['path']), $templates))[ly.value] ?? '{{ url('demo') }}/'+sp.value+'/'+ly.value)">معاينة</button>
  </form>
</div>
@endsection
