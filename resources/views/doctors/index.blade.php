@extends('layouts.app')
@section('title', t('الأطباء'))
@section('content')
<div class="page-head"><div><h1>{{ t('الأطباء') }}</h1><p class="muted">{{ t('فريق العيادة وجداول العمل') }}</p></div><a class="btn primary" href="{{ route('doctors.create') }}"><i class="bi bi-person-plus-fill"></i> {{ t('طبيب جديد') }}</a></div>
@if($doctors->isEmpty())<div class="card empty"><i class="bi bi-person-badge"></i>{{ t('لم تتم إضافة أطباء بعد') }}</div>@else
<div class="grid g3">
@foreach($doctors as $d)
  <div class="card" style="{{ $d->active ? '' : 'opacity:.6' }}">
    <div class="profile-head" style="gap:14px"><span class="avatar lg" style="width:64px;height:64px;font-size:26px">{{ $d->initial }}</span>
      <div><h2 style="font-size:19px">{{ $d->name }}</h2><div class="muted">{{ $d->specialty ?: '—' }}</div></div></div>
    <dl class="kv mt" style="grid-template-columns:90px 1fr"><dt>{{ t('الكشف') }}</dt><dd>{{ money($d->fee) }}</dd><dt>{{ t('الدوام') }}</dt><dd>{{ ftime($d->start_time) }} - {{ ftime($d->end_time) }}</dd>
      <dt>{{ t('الأيام') }}</dt><dd>{{ collect($d->work_days ?? [])->map(fn($x)=>t(config('clinic.days.'.$x)))->implode(t('، ')) ?: '—' }}</dd><dt>{{ t('الهاتف') }}</dt><dd><span class="ltr">{{ $d->phone ?: '—' }}</span></dd></dl>
    <div class="tags mt"><span class="badge b-info">{{ t('اليوم:') }} {{ $d->today_count }}</span><span class="badge b-primary">{{ t('الإجمالي:') }} {{ $d->appointments_count }}</span>@unless($d->active)<span class="badge b-danger">{{ t('غير نشط') }}</span>@endunless</div>
    <div class="btn-row mt"><a class="btn sm" href="{{ route('doctors.edit', $d) }}"><i class="bi bi-pencil"></i> {{ t('تعديل') }}</a>
      <form method="POST" action="{{ route('doctors.destroy', $d) }}" data-confirm="{{ t('حذف الطبيب؟') }}">@csrf @method('DELETE')<button class="btn sm danger"><i class="bi bi-trash"></i></button></form></div>
  </div>
@endforeach
</div>@endif
@endsection
