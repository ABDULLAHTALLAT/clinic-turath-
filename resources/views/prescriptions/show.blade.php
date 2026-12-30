@extends('layouts.app')
@section('title', t('وصفة طبية'))
@section('content')
<div class="page-head no-print"><h1>{{ t('الوصفة الطبية') }}</h1><div class="actions"><a class="btn" href="{{ route('prescriptions.index') }}"><i class="bi bi-arrow-right"></i> {{ t('رجوع') }}</a><a class="btn" href="{{ route('prescriptions.edit', $prescription) }}"><i class="bi bi-pencil"></i> {{ t('تعديل') }}</a><button class="btn primary" data-print><i class="bi bi-printer-fill"></i> {{ t('طباعة') }}</button></div></div>
<div class="sheet">
  <div class="sheet-head"><div><h2>{{ setting('clinic_name', config('app.name')) }}</h2><div style="color:#555">{{ setting('clinic_address') }} @if(setting('clinic_phone')) — <span class="ltr">{{ setting('clinic_phone') }}</span>@endif</div></div><img src="{{ asset('images/logo.png') }}" alt=""></div>
  <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px"><div><b>{{ t('المريض:') }}</b> {{ $prescription->patient->name }} @if($prescription->patient->age) ({{ $prescription->patient->age }} {{ t('سنة)') }} @endif<br><b>{{ t('الكود:') }}</b> {{ $prescription->patient->code }}</div>
    <div style="text-align:left"><b>{{ t('التاريخ:') }}</b> {{ fdate($prescription->date) }}<br><b>{{ t('الطبيب:') }}</b> {{ $prescription->doctor?->name }}</div></div>
  @if($prescription->diagnosis)<p style="margin-top:12px"><b>{{ t('التشخيص:') }}</b> {{ $prescription->diagnosis }}</p>@endif
  @if($prescription->patient->allergies)<p style="color:#b91c1c"><b>⚠ {{ t('حساسية:') }}</b> {{ $prescription->patient->allergies }}</p>@endif
  <div class="rx-mark">℞</div>
  <table><thead><tr><th>#</th><th>{{ t('الدواء') }}</th><th>{{ t('الجرعة') }}</th><th>{{ t('التكرار') }}</th><th>{{ t('المدة') }}</th><th>{{ t('تعليمات') }}</th></tr></thead><tbody>
    @foreach($prescription->items as $i => $it)<tr><td>{{ $i+1 }}</td><td><b><span class="ltr">{{ $it->medicine }}</span></b></td><td>{{ $it->dosage }}</td><td>{{ $it->frequency }}</td><td>{{ $it->duration }}</td><td>{{ $it->instructions }}</td></tr>@endforeach</tbody></table>
  @if($prescription->notes)<p style="margin-top:16px"><b>{{ t('ملاحظات:') }}</b> {{ $prescription->notes }}</p>@endif
  <div class="sign"><div>{{ t('توقيع الطبيب') }}<br>{{ $prescription->doctor?->name }}</div><div>{{ t('ختم العيادة') }}</div></div>
  <p style="text-align:center;color:#777;margin-top:26px;font-size:13px">{{ setting('footer_note') }}</p>
</div>
@endsection
