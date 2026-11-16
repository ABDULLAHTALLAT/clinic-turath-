@extends('layouts.app')
@section('title', 'تقرير طبي')
@section('content')
<div class="page-head"><div><h1>التقرير الطبي</h1><p class="muted">{{ $record->patient->name }} — {{ fdate($record->visit_date) }}</p></div>
  <div class="actions no-print"><a class="btn" href="{{ route('records.index') }}"><i class="bi bi-arrow-right"></i> رجوع</a><button class="btn" data-print><i class="bi bi-printer"></i> طباعة</button><a class="btn" href="{{ route('prescriptions.create', ['patient_id'=>$record->patient_id,'record_id'=>$record->id]) }}"><i class="bi bi-capsule"></i> إنشاء وصفة</a><a class="btn primary" href="{{ route('records.edit', $record) }}"><i class="bi bi-pencil-square"></i> تعديل</a></div></div>
<div class="stack">
  <div class="card"><div class="vitals">
    <div class="vital"><i class="bi bi-heart-pulse"></i><b>{{ $record->blood_pressure ?: '—' }}</b><small>الضغط</small></div>
    <div class="vital"><i class="bi bi-activity"></i><b>{{ $record->heart_rate ?: '—' }}</b><small>النبض</small></div>
    <div class="vital"><i class="bi bi-thermometer-half"></i><b>{{ $record->temperature ?: '—' }}</b><small>الحرارة</small></div>
    <div class="vital"><i class="bi bi-speedometer2"></i><b>{{ $record->weight ?: '—' }}</b><small>الوزن</small></div>
    <div class="vital"><i class="bi bi-rulers"></i><b>{{ $record->height ?: '—' }}</b><small>الطول</small></div></div></div>
  <div class="card"><dl class="kv"><dt>المريض</dt><dd><a href="{{ route('patients.show', $record->patient_id) }}" style="color:var(--primary-2)">{{ $record->patient->name }}</a></dd><dt>الطبيب</dt><dd>{{ $record->doctor?->name ?? '—' }}</dd>
    <dt>الشكوى</dt><dd>{{ $record->complaint ?: '—' }}</dd><dt>التشخيص</dt><dd>{{ $record->diagnosis ?: '—' }}</dd><dt>خطة العلاج</dt><dd>{{ $record->treatment ?: '—' }}</dd><dt>ملاحظات</dt><dd>{{ $record->notes ?: '—' }}</dd><dt>المتابعة</dt><dd>{{ fdate($record->next_visit) }}</dd></dl></div>
  @if($record->prescriptions->isNotEmpty())<div class="card no-print"><div class="card-head"><h3><i class="bi bi-capsule"></i> الوصفات المرتبطة</h3></div>
    @foreach($record->prescriptions as $x)<a class="n-row info" href="{{ route('prescriptions.show', $x) }}"><i class="bi bi-capsule-pill"></i><span>وصفة {{ fdate($x->date) }} — {{ $x->items_count }} دواء</span></a>@endforeach</div>@endif
</div>
@endsection
