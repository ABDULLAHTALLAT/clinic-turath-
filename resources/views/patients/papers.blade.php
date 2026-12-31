@extends('layouts.app')
@section('title', $patient->name)
@section('content')
@php $doctor = auth()->user()->hasRole('doctor'); @endphp
<div class="page-head"><div><h1>{{ $patient->name }}</h1><p class="muted">{{ t('الروشتات والتحاليل والأشعة') }}</p></div>
  <div class="actions"><a class="btn" href="{{ route('patients.show', $patient) }}">{{ t('ملف المريض') }}</a>
    <form method="post" action="{{ route('patients.upload-link', $patient) }}" target="_blank" style="display:inline">@csrf<button class="btn primary"><i class="bi bi-whatsapp"></i> {{ t('أرسل رابط الرفع للمريض') }}</button></form></div></div>
@if($doctor)
<div class="card" style="margin-bottom:16px"><div class="card-head"><h3><i class="bi bi-capsule"></i> {{ t('الوصفات') }} ({{ $patient->prescriptions->count() }})</h3><a class="btn sm" href="{{ route('prescriptions.create', ['patient_id'=>$patient->id]) }}">{{ t('وصفة') }}</a></div>
  @forelse($patient->prescriptions as $x)<div class="p-row" style="padding:8px 0"><span>{{ fdate($x->date) }} • {{ \Illuminate\Support\Str::limit($x->diagnosis, 40) ?: '—' }}</span><a class="btn sm" href="{{ route('prescriptions.show', $x) }}">{{ t('عرض / طباعة') }}</a></div>
  @empty<div class="empty">{{ t('لا توجد وصفات') }}</div>@endforelse
</div>
@endif
@foreach(\App\Models\PatientFile::KINDS as $k => $label)
  @php $files = $patient->files->where('kind', $k); @endphp
  @continue($k === 'other' && $files->isEmpty())
  <div class="card" style="margin-bottom:16px"><div class="card-head"><h3>{{ t($label) }} ({{ $files->count() }})</h3></div>
    @forelse($files as $f)<div class="p-row" style="padding:8px 0"><span style="min-width:0;overflow-wrap:anywhere">{{ fdate($f->created_at) }} • {{ $f->original_name }} • {{ $f->lab?->name ?? ($f->uploaded_by ? t('العيادة') : t('المريض')) }}</span>@if($doctor)<a class="btn sm" href="{{ route('files.download', $f) }}">{{ t('تنزيل') }}</a>@endif</div>
    @empty<div class="empty">{{ t('لا توجد ملفات') }}</div>@endforelse
  </div>
@endforeach
<form class="card toolbar" method="post" action="{{ route('files.store', $patient) }}" enctype="multipart/form-data">@csrf
  <select name="kind">@foreach(\App\Models\PatientFile::KINDS as $k => $l)<option value="{{ $k }}">{{ t($l) }}</option>@endforeach</select>
  <input type="file" name="files[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.webp"><button class="btn">{{ t('رفع') }}</button></form>
@endsection
