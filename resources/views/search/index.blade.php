@extends('layouts.app')
@section('title', t('بحث'))
@section('content')
<div class="page-head"><div><h1>{{ t('نتائج البحث') }}</h1><p class="muted">{{ $q ? t('عن: ').$q : t('اكتب كلمتين على الأقل للبحث') }}</p></div></div>
@php $none = $res['patients']->isEmpty() && $res['doctors']->isEmpty() && $res['appointments']->isEmpty() && $res['items']->isEmpty(); @endphp
@if($none)<div class="card empty"><i class="bi bi-search"></i>{{ t('لا توجد نتائج') }}</div>@else
<div class="grid g2">
  @if($res['patients']->isNotEmpty())<div class="card"><div class="card-head"><h3><i class="bi bi-people-fill"></i> {{ t('المرضى') }}</h3></div><div class="n-list">@foreach($res['patients'] as $p)<a class="n-row info" href="{{ route('patients.show', $p) }}"><span class="avatar sm" style="background:{{ $p->color }}">{{ $p->initial }}</span><span>{{ $p->name }} <small class="muted">{{ $p->code }}</small></span></a>@endforeach</div></div>@endif
  @if($res['doctors']->isNotEmpty())<div class="card"><div class="card-head"><h3><i class="bi bi-person-badge-fill"></i> {{ t('الأطباء') }}</h3></div><div class="n-list">@foreach($res['doctors'] as $d)<div class="n-row info"><i class="bi bi-person-badge"></i><span>{{ $d->name }} — {{ $d->specialty }}</span></div>@endforeach</div></div>@endif
  @if($res['appointments']->isNotEmpty())<div class="card"><div class="card-head"><h3><i class="bi bi-calendar2-check-fill"></i> {{ t('المواعيد') }}</h3></div><div class="n-list">@foreach($res['appointments'] as $a)<a class="n-row info" href="{{ route('appointments.index', ['date'=>$a->date]) }}"><i class="bi bi-calendar-event"></i><span>{{ $a->patient->name }} — {{ fdate($a->date) }} {{ ftime($a->time) }}</span></a>@endforeach</div></div>@endif
  @if($res['items']->isNotEmpty())<div class="card"><div class="card-head"><h3><i class="bi bi-box-seam-fill"></i> {{ t('المخزون') }}</h3></div><div class="n-list">@foreach($res['items'] as $i)<a class="n-row info" href="{{ route('inventory.edit', $i) }}"><i class="bi bi-box"></i><span>{{ $i->name }} — {{ $i->quantity }} {{ $i->unit }}</span></a>@endforeach</div></div>@endif
</div>@endif
@endsection
