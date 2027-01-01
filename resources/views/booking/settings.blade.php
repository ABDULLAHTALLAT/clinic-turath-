@extends('layouts.app')
@section('title', t('إعدادات الحجز'))
@section('content')
<div class="page-head"><div><h1>{{ t('إعدادات الحجز') }}</h1><p class="muted">{{ t('الحجز متاح للمرضى حتى') }} <span dir="ltr">{{ \App\Support\Booking::lastDay()->format('Y/m/d') }}</span></p></div>
  @if($site)<div class="actions"><a class="btn" href="{{ route('site.show', $site->slug) }}" target="_blank">{{ t('صفحة الحجز') }}</a></div>
  @else<div class="actions"><a class="btn" href="{{ route('site.my') }}">{{ t('اختر تصميم موقع العيادة أولاً') }}</a></div>@endif</div>
<form method="post" action="{{ route('booking.update') }}">@csrf
  <div class="card" style="margin-bottom:16px">
    <div class="card-head"><h3>{{ t('طريقة الحجز') }}</h3></div>
    <div class="pick-grid" style="margin-bottom:14px">
      <label><input type="radio" name="mode" value="clock" @checked($cfg['mode'] === 'clock')>{{ t('المريض يختار الساعة') }}</label>
      <label><input type="radio" name="mode" value="queue" @checked($cfg['mode'] === 'queue')>{{ t('المريض يختار اليوم ويأخذ رقم دور') }}</label>
    </div>
    <div class="form-grid">
      <div class="field"><label for="work_start">{{ t('من الساعة') }}</label><input id="work_start" type="time" name="work_start" value="{{ setting('work_start', '09:00') }}" required></div>
      <div class="field"><label for="work_end">{{ t('إلى الساعة') }}</label><input id="work_end" type="time" name="work_end" value="{{ setting('work_end', '21:00') }}" required></div>
      <div class="field"><label for="step">{{ t('مدة الكشف بالدقائق') }}</label><select id="step" name="step">@foreach([10,15,20,30,45,60] as $m)<option @selected($cfg['step'] == $m)>{{ $m }}</option>@endforeach</select></div>
    </div>
    <label><b>{{ t('أيام الإجازة') }}</b></label>
    <div class="pick-grid" style="margin-top:6px">
      @foreach([6=>'السبت',0=>'الأحد',1=>'الاثنين',2=>'الثلاثاء',3=>'الأربعاء',4=>'الخميس',5=>'الجمعة'] as $i => $day)<label><input type="checkbox" name="days_off[]" value="{{ $i }}" @checked(in_array($i, $cfg['days_off']))>{{ t($day) }}</label>@endforeach
    </div>
  </div>

  <div class="card" style="margin-bottom:16px">
    <div class="card-head"><h3>{{ t('حقول فورم الحجز') }}</h3></div>
    <p class="muted sm">{{ t('الاسم ورقم الواتساب إجباريين دائماً.') }}</p>
    <div class="form-grid">
      @foreach(\App\Support\Booking::OPTIONAL as $k => $label)
        <div class="field"><label for="f-{{ $k }}">{{ t($label) }}</label><select id="f-{{ $k }}" name="fields[{{ $k }}]">@foreach(['optional'=>'اختياري','required'=>'إجباري','hidden'=>'مخفي'] as $v => $l)<option value="{{ $v }}" @selected(($cfg['fields'][$k] ?? 'optional') === $v)>{{ t($l) }}</option>@endforeach</select></div>
      @endforeach
    </div>
    <div class="field"><label for="services">{{ t('الخدمات (خدمة في كل سطر)') }}</label><textarea id="services" name="services" rows="4" style="width:100%">{{ implode("\n", $cfg['services']) }}</textarea></div>
    <label><b>{{ t('أسئلة إضافية من عندك') }}</b></label>
    @for($i = 0; $i < 5; $i++)
      <div class="toolbar" style="margin-top:8px"><input class="input" style="flex:1;min-width:0" name="custom[{{ $i }}][label]" maxlength="60" value="{{ $cfg['custom'][$i]['label'] ?? '' }}" placeholder="{{ t('مثال: السن') }}">
        <label style="display:flex;gap:6px;align-items:center"><input type="checkbox" name="custom[{{ $i }}][required]" value="1" @checked($cfg['custom'][$i]['required'] ?? false)>{{ t('إجباري') }}</label></div>
    @endfor
  </div>

  <div class="card" style="margin-bottom:16px">
    <div class="card-head"><h3><i class="bi bi-whatsapp"></i> {{ t('تنبيه واتساب بالحجز الجديد') }}</h3></div>
    <p class="muted sm">{{ t('يحتاج حساب WhatsApp Business API (من صفحة الإعدادات) وقالب معتمد بأربعة متغيرات: المريض، التاريخ، الوقت، موبايل المريض.') }}</p>
    <div class="form-grid">
      <div class="field"><label for="wa_notify_phone">{{ t('رقم الواتساب الذي يصله التنبيه') }}</label><input id="wa_notify_phone" name="wa_notify_phone" dir="ltr" value="{{ setting('wa_notify_phone') }}"></div>
      <div class="field"><label for="wa_booking_template">{{ t('اسم قالب الحجز الجديد') }}</label><input id="wa_booking_template" name="wa_booking_template" dir="ltr" value="{{ setting('wa_booking_template') }}"></div>
    </div>
  </div>
  <button class="btn primary">{{ t('حفظ الإعدادات') }}</button>
</form>
@endsection
