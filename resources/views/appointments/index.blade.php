@extends('layouts.app')
@section('title', t('المواعيد'))
@section('content')
<div class="page-head"><div><h1>{{ t('المواعيد') }}</h1><p class="muted">{{ t('حجز ومتابعة مواعيد المرضى') }}</p></div><a class="btn primary" href="{{ route('appointments.create', ['date' => $date]) }}"><i class="bi bi-calendar-plus"></i> {{ t('حجز موعد') }}</a></div>
@php $keep = array_filter(['doctor_id' => request('doctor_id')]); @endphp
<form class="toolbar card p-search" method="GET" style="margin-bottom:16px"><input type="hidden" name="date" value="{{ $date }}">
  <input class="input" name="q" value="{{ $search }}" placeholder="{{ t('اسم أو هاتف المريض') }}" style="flex:1;min-width:0">
  <select name="doctor_id" onchange="this.form.submit()"><option value="">{{ t('كل الأطباء') }}</option>@foreach($doctors as $id => $n)<option value="{{ $id }}" @selected(request('doctor_id')==$id)>{{ $n }}</option>@endforeach</select>
  <button class="btn"><i class="bi bi-search"></i> {{ t('بحث') }}</button>
</form>

<div class="card" style="margin-bottom:16px">
  <div class="card-head" style="justify-content:space-between;gap:8px">
    <a class="btn sm" href="{{ route('appointments.index', $keep + ['date' => $month->copy()->subMonth()->toDateString()]) }}">{{ t('السابق') }}</a>
    <h3><span dir="ltr">{{ $month->format('m / Y') }}</span></h3>
    <div class="btn-row"><a class="btn sm" href="{{ route('appointments.index', $keep) }}">{{ t('اليوم') }}</a>
      <a class="btn sm" href="{{ route('appointments.index', $keep + ['date' => $month->copy()->addMonth()->toDateString()]) }}">{{ t('التالي') }}</a></div>
  </div>
  <div class="cal cal-pick">
    @foreach(['السبت','الأحد','الاثنين','الثلاثاء','الأربعاء','الخميس','الجمعة'] as $d)<b>{{ t($d) }}</b>@endforeach
    @for($i = 0; $i < ($month->dayOfWeek + 1) % 7; $i++)<div class="blank"></div>@endfor
    @for($d = 1; $d <= $month->daysInMonth; $d++)
      @php $key = $month->format('Y-m-').sprintf('%02d', $d); $list = $days->get($key, collect()); $off = $list->where('status', 'cancelled')->count(); $on = $list->count() - $off; @endphp
      <a href="{{ route('appointments.index', $keep + ['date' => $key]) }}#day" @class(['has' => $on, 'today' => $key === today()->toDateString(), 'sel' => $key === $date])>
        <span>{{ $d }}</span>
        @if($on)<i class="n">{{ $on }}</i>@endif
        @if($off)<i class="n off" title="{{ t('الملغاة') }}">{{ $off }}</i>@endif
      </a>
    @endfor
  </div>
</div>

<div id="day">
  <h2 style="margin:0 0 12px;font-size:19px">@if($search !== ''){{ t('نتائج البحث') }}: {{ $search }}@else{{ t('حجوزات يوم') }} <span dir="ltr">{{ fdate($date) }}</span>@endif</h2>
  <div class="counts">
    @foreach(['' => ['كل الحجوزات', $all->count()], 'past' => ['السابقة', $groups->get('past')?->count() ?? 0], 'upcoming' => ['القادمة', $groups->get('upcoming')?->count() ?? 0], 'cancelled' => ['الملغاة', $groups->get('cancelled')?->count() ?? 0]] as $k => [$label, $count])
      <a href="{{ route('appointments.index', $keep + array_filter(['date' => $date, 'q' => $search, 'show' => $k])) }}#day" @class(['c-'.($k ?: 'all'), 'on' => (string) $show === $k])><b>{{ $count }}</b><span>{{ t($label) }}</span></a>
    @endforeach
  </div>
</div>

<div class="card">
  @if($appointments->isEmpty())<div class="empty"><i class="bi bi-calendar-x"></i>{{ t('لا توجد مواعيد') }}</div>@else
  <div class="table-wrap"><table>
    <thead><tr><th>{{ t('المريض') }}</th>@if($search !== '')<th>{{ t('التاريخ') }}</th>@endif<th>{{ t('الساعة') }}</th><th>{{ t('الطبيب') }}</th><th>{{ t('الإجراء') }}</th><th>{{ t('الحالة') }}</th><th></th></tr></thead>
    <tbody>@foreach($appointments as $a)<tr>
      <td><a class="cell-user" href="{{ route('patients.show', $a->patient_id) }}"><span class="avatar sm">{{ mb_substr($a->patient->name,0,1) }}</span><span><b>{{ $a->patient->name }}</b><small><span class="ltr">{{ $a->patient->phone }}</span></small></span></a></td>
      @if($search !== '')<td>{{ fdate($a->date) }}</td>@endif<td>{{ ftime($a->time) }}</td><td>{{ $a->doctor?->name ?? '—' }}</td><td>{{ t($a->type) }}</td>
      <td><form method="POST" action="{{ route('appointments.status', $a) }}">@csrf @method('PATCH')<select name="status" class="status-select s-{{ status_class($a->status) }}" onchange="this.form.submit()">@foreach(config('clinic.status') as $k => $s)<option value="{{ $k }}" @selected($a->status===$k)>{{ t($s[0]) }}</option>@endforeach</select></form></td>
      <td><div class="btn-row">
        @if(auth()->user()->hasRole('receptionist') && $a->status==='completed' && !$a->invoice)<a class="btn ico" title="{{ t('إنشاء فاتورة') }}" href="{{ route('invoices.create', ['appointment_id'=>$a->id]) }}"><i class="bi bi-receipt"></i></a>@endif
        @if(auth()->user()->hasRole('doctor'))<a class="btn ico" title="{{ t('وصفة') }}" href="{{ route('prescriptions.create', ['patient_id'=>$a->patient_id]) }}"><i class="bi bi-capsule"></i></a>@endif
        <a class="btn ico" href="{{ route('appointments.edit', $a) }}" title="{{ t('تعديل') }}"><i class="bi bi-pencil"></i></a>
        <form method="POST" action="{{ route('appointments.destroy', $a) }}" data-confirm="{{ t('حذف الموعد؟') }}">@csrf @method('DELETE')<button class="btn ico danger" title="{{ t('حذف') }}"><i class="bi bi-trash"></i></button></form></div></td>
    </tr>@endforeach</tbody></table></div>
  @endif
</div>
@endsection
