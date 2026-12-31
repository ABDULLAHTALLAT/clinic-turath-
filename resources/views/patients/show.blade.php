@extends('layouts.app')
@section('title', $patient->name)
@section('content')
@php $u = auth()->user(); @endphp
<div class="page-head"><div></div><div class="actions">
  <a class="btn" href="{{ route('appointments.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-calendar-plus"></i> {{ t('موعد') }}</a>
  @if($u->hasRole('doctor'))<a class="btn" href="{{ route('records.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-clipboard2-plus"></i> {{ t('تقرير') }}</a><a class="btn" href="{{ route('prescriptions.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-capsule"></i> {{ t('وصفة') }}</a>@endif
  @if($u->hasRole('receptionist'))<a class="btn" href="{{ route('invoices.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-receipt"></i> {{ t('فاتورة') }}</a>@endif
  <a class="btn primary" href="{{ route('patients.edit', $patient) }}"><i class="bi bi-pencil-square"></i> {{ t('تعديل') }}</a>
  @if($u->hasRole('admin'))<form method="POST" action="{{ route('patients.destroy', $patient) }}" data-confirm="{{ t('أرشفة المريض؟ سجلاته وفواتيره تظل محفوظة.') }}" style="display:inline">@csrf @method('DELETE')<button class="btn danger"><i class="bi bi-trash"></i> {{ t('حذف') }}</button></form>@endif</div></div>

<form class="card" method="post" action="{{ route('patients.message', $patient) }}" target="_self" style="margin-bottom:16px">@csrf
  <textarea name="message" rows="2" required placeholder="{{ t('اكتب رسالة للمريض') }}" style="width:100%">{{ $waText }}</textarea>
  <button class="btn primary" name="channel" value="whatsapp" formtarget="_blank">{{ t('واتساب') }}</button>
  <button class="btn" name="channel" value="email">{{ t('إيميل') }}</button>
</form>
<div class="grid" style="grid-template-columns:340px 1fr;align-items:start">
  <div class="stack">
    @php $last = \App\Models\AuditLog::where('subject', 'Patient')->where('subject_id', $patient->id)->latest('id')->first(); @endphp
    @if($last)<div class="muted sm">{{ t('آخر تعديل بواسطة') }}: {{ $last->user_name ?? t('المريض / الموقع') }} — <span class="ltr">{{ $last->created_at->format('Y/m/d H:i') }}</span></div>@endif
    <div class="card profile-head" style="flex-direction:column;text-align:center">
      <span class="avatar lg" style="background:{{ $patient->color }}">{{ $patient->initial }}</span>
      <div><h2>{{ $patient->name }}</h2><div class="tags" style="justify-content:center"><span class="pill">{{ $patient->code }}</span><span class="pill">{{ $patient->gender==='male'?t('ذكر'):t('أنثى') }}</span>@if($patient->age)<span class="pill">{{ $patient->age }} {{ t('سنة') }}</span>@endif @if($patient->blood_type)<span class="pill" style="background:#fee2e2;color:#b91c1c">{{ $patient->blood_type }}</span>@endif</div></div>
    </div>
    <div class="card"><div class="card-head"><h3><i class="bi bi-person-lines-fill"></i> {{ t('بيانات التواصل') }}</h3></div>
      <dl class="kv"><dt>{{ t('الهاتف') }}</dt><dd><span class="ltr">{{ $patient->phone ?: '—' }}</span></dd><dt>{{ t('البريد') }}</dt><dd>{{ $patient->email ?: '—' }}</dd><dt>{{ t('العنوان') }}</dt><dd>{{ $patient->address ?: '—' }}</dd><dt>{{ t('طوارئ') }}</dt><dd><span class="ltr">{{ $patient->emergency_contact ?: '—' }}</span></dd><dt>{{ t('تاريخ الميلاد') }}</dt><dd>{{ fdate($patient->birth_date) }}</dd></dl></div>
    <div class="card"><div class="card-head"><h3><i class="bi bi-heart-pulse"></i> {{ t('معلومات طبية') }}</h3></div>
      <dl class="kv"><dt>{{ t('الحساسية') }}</dt><dd>{{ $patient->allergies ?: t('لا يوجد') }}</dd><dt>{{ t('أمراض مزمنة') }}</dt><dd>{{ $patient->chronic_diseases ?: t('لا يوجد') }}</dd><dt>{{ t('ملاحظات') }}</dt><dd>{{ $patient->notes ?: '—' }}</dd></dl></div>
  </div>

  <div class="card">
    <div class="tabs-nav" data-tabs>
      <button data-tab="ap">{{ t('المواعيد') }} ({{ $patient->appointments->count() }})</button>
      @if($u->hasRole('doctor'))<button data-tab="rc">{{ t('التقارير') }} ({{ $patient->records->count() }})</button><button data-tab="rx">{{ t('الوصفات') }} ({{ $patient->prescriptions->count() }})</button>@endif
      <button data-tab="fl">{{ t('التحاليل والأشعة') }} ({{ $patient->files->count() }})</button>
      @if($u->hasRole('receptionist'))<button data-tab="iv">{{ t('الفواتير') }} ({{ $patient->invoices->count() }})</button>@endif
    </div>
    <div class="mt">
      <div class="tab-panel" data-panel="ap">@if($patient->appointments->isEmpty())<div class="empty"><i class="bi bi-calendar-x"></i>{{ t('لا توجد مواعيد') }}</div>@else<div class="table-wrap"><table><thead><tr><th>{{ t('التاريخ') }}</th><th>{{ t('الساعة') }}</th><th>{{ t('الطبيب') }}</th><th>{{ t('النوع') }}</th><th>{{ t('الحالة') }}</th></tr></thead><tbody>
        @foreach($patient->appointments as $a)<tr><td>{{ fdate($a->date) }}</td><td>{{ ftime($a->time) }}</td><td>{{ $a->doctor?->name ?? '—' }}</td><td>{{ t($a->type) }}</td><td>{{ badge('status', $a->status) }}</td></tr>@endforeach</tbody></table></div>@endif</div>
      @if($u->hasRole('doctor'))
      <div class="tab-panel" data-panel="rc">@if($patient->records->isEmpty())<div class="empty"><i class="bi bi-clipboard2"></i>{{ t('لا توجد تقارير') }}</div>@else<div class="table-wrap"><table><thead><tr><th>{{ t('التاريخ') }}</th><th>{{ t('التشخيص') }}</th><th>{{ t('الطبيب') }}</th><th></th></tr></thead><tbody>
        @foreach($patient->records as $r)<tr><td>{{ fdate($r->visit_date) }}</td><td>{{ \Illuminate\Support\Str::limit($r->diagnosis, 50) ?: '—' }}</td><td>{{ $r->doctor?->name ?? '—' }}</td><td><a class="btn sm" href="{{ route('records.show', $r) }}">{{ t('عرض') }}</a></td></tr>@endforeach</tbody></table></div>@endif</div>
      <div class="tab-panel" data-panel="rx">@if($patient->prescriptions->isEmpty())<div class="empty"><i class="bi bi-capsule"></i>{{ t('لا توجد وصفات') }}</div>@else<div class="table-wrap"><table><thead><tr><th>{{ t('التاريخ') }}</th><th>{{ t('التشخيص') }}</th><th>{{ t('الأدوية') }}</th><th></th></tr></thead><tbody>
        @foreach($patient->prescriptions as $x)<tr><td>{{ fdate($x->date) }}</td><td>{{ \Illuminate\Support\Str::limit($x->diagnosis, 40) ?: '—' }}</td><td>{{ $x->items_count }}</td><td><a class="btn sm" href="{{ route('prescriptions.show', $x) }}">{{ t('عرض / طباعة') }}</a></td></tr>@endforeach</tbody></table></div>@endif</div>
      @endif
      <div class="tab-panel" data-panel="fl">
        <form method="post" action="{{ route('patients.upload-link', $patient) }}" target="_blank" style="margin-bottom:12px">@csrf<button class="btn primary"><i class="bi bi-whatsapp"></i> {{ t('أرسل رابط الرفع للمريض') }}</button></form>
        <form class="toolbar" method="post" action="{{ route('files.store', $patient) }}" enctype="multipart/form-data">@csrf
          <select name="kind">@foreach(\App\Models\PatientFile::KINDS as $k => $l)<option value="{{ $k }}">{{ t($l) }}</option>@endforeach</select>
          <input type="file" name="files[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.webp"><button class="btn">{{ t('رفع') }}</button></form>
        @if($patient->files->isEmpty())<div class="empty"><i class="bi bi-file-earmark-medical"></i>{{ t('لا توجد ملفات') }}</div>@else<div class="table-wrap"><table><thead><tr><th>{{ t('التاريخ') }}</th><th>{{ t('النوع') }}</th><th>{{ t('الملف') }}</th><th>{{ t('بواسطة') }}</th><th></th></tr></thead><tbody>
        @foreach($patient->files->sortByDesc('id') as $f)<tr><td>{{ fdate($f->created_at) }}</td><td>{{ t(\App\Models\PatientFile::KINDS[$f->kind] ?? '') }}</td><td>{{ $f->original_name }}</td><td>{{ $f->lab?->name ?? ($f->uploaded_by ? t('العيادة') : t('المريض')) }}</td>
          <td>@if($u->hasRole('doctor'))<div class="btn-row"><a class="btn sm" href="{{ route('files.download', $f) }}">{{ t('تنزيل') }}</a><form method="post" action="{{ route('files.destroy', $f) }}" data-confirm="{{ t('حذف الملف؟') }}">@csrf @method('DELETE')<button class="btn ico sm danger"><i class="bi bi-trash"></i></button></form></div>@endif</td></tr>@endforeach</tbody></table></div>@endif
      </div>
      @if($u->hasRole('receptionist'))
      <div class="tab-panel" data-panel="iv">@if($patient->invoices->isEmpty())<div class="empty"><i class="bi bi-receipt"></i>{{ t('لا توجد فواتير') }}</div>@else<div class="table-wrap"><table><thead><tr><th>{{ t('الرقم') }}</th><th>{{ t('التاريخ') }}</th><th>{{ t('الإجمالي') }}</th><th>{{ t('المدفوع') }}</th><th>{{ t('الحالة') }}</th><th></th></tr></thead><tbody>
        @foreach($patient->invoices as $i)<tr><td>{{ $i->number }}</td><td>{{ fdate($i->date) }}</td><td>{{ money($i->total) }}</td><td>{{ money($i->paid) }}</td><td>{{ badge('invoice_status', $i->status) }}</td><td><a class="btn sm" href="{{ route('invoices.show', $i) }}">{{ t('عرض') }}</a></td></tr>@endforeach</tbody></table></div>@endif</div>
      @endif
    </div>
  </div>
</div>
<style>@media(max-width:1000px){.content .grid[style*="340px"]{grid-template-columns:1fr!important}}</style>
@endsection
