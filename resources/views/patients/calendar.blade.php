@extends('layouts.app')
@section('title', $patient->name)
@section('content')
<div class="page-head"><div><h1>{{ $patient->name }}</h1><p class="muted">{{ t('المواعيد') }}</p></div>
  <div class="actions"><a class="btn" href="{{ route('patients.show', $patient) }}">{{ t('ملف المريض') }}</a><a class="btn primary" href="{{ route('appointments.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-calendar-plus"></i> {{ t('موعد') }}</a></div></div>
<div class="card" style="margin-bottom:16px">
  <div class="card-head" style="justify-content:space-between">
    <a class="btn sm" href="{{ route('patients.calendar', [$patient, 'm' => $month->copy()->subMonth()->format('Y-m')]) }}">{{ t('السابق') }}</a>
    <h3 class="ltr">{{ $month->format('m / Y') }}</h3>
    <a class="btn sm" href="{{ route('patients.calendar', [$patient, 'm' => $month->copy()->addMonth()->format('Y-m')]) }}">{{ t('التالي') }}</a>
  </div>
  <div class="cal">
    @foreach(['السبت','الأحد','الاثنين','الثلاثاء','الأربعاء','الخميس','الجمعة'] as $d)<b>{{ t($d) }}</b>@endforeach
    @for($i = 0; $i < ($month->dayOfWeek + 1) % 7; $i++)<div class="blank"></div>@endfor
    @for($d = 1; $d <= $month->daysInMonth; $d++)
      @php $key = $month->format('Y-m-').sprintf('%02d', $d); $list = $byDay->get($key); @endphp
      <div @class(['has' => $list, 'today' => $key === today()->toDateString()])>{{ $d }}@foreach($list ?? [] as $a)<small>{{ substr((string) $a->time, 0, 5) }}</small>@endforeach</div>
    @endfor
  </div>
</div>
<div class="card">
  @if($all->isEmpty())<div class="empty"><i class="bi bi-calendar-x"></i>{{ t('لا توجد مواعيد') }}</div>@else
  <div class="table-wrap"><table><thead><tr><th>{{ t('التاريخ') }}</th><th>{{ t('الساعة') }}</th><th>{{ t('الطبيب') }}</th><th>{{ t('النوع') }}</th><th>{{ t('الحالة') }}</th></tr></thead><tbody>
    @foreach($all as $a)<tr><td>{{ fdate($a->date) }}</td><td>{{ ftime($a->time) }}</td><td>{{ $a->doctor?->name ?? '—' }}</td><td>{{ t($a->type) }}</td><td>{{ badge('status', $a->status) }}</td></tr>@endforeach</tbody></table></div>@endif
</div>
@endsection
