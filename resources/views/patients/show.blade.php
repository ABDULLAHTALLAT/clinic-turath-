@extends('layouts.app')
@section('title', $patient->name)
@section('content')
@php $u = auth()->user(); @endphp
<div class="page-head"><div></div><div class="actions">
  <a class="btn" href="{{ route('appointments.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-calendar-plus"></i> موعد</a>
  @if($u->hasRole('doctor'))<a class="btn" href="{{ route('records.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-clipboard2-plus"></i> تقرير</a><a class="btn" href="{{ route('prescriptions.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-capsule"></i> وصفة</a>@endif
  @if($u->hasRole('receptionist'))<a class="btn" href="{{ route('invoices.create', ['patient_id'=>$patient->id]) }}"><i class="bi bi-receipt"></i> فاتورة</a>@endif
  <a class="btn primary" href="{{ route('patients.edit', $patient) }}"><i class="bi bi-pencil-square"></i> تعديل</a></div></div>

<form class="card" method="post" action="{{ route('patients.message', $patient) }}" target="_self" style="margin-bottom:16px">@csrf
  <textarea name="message" rows="2" required placeholder="اكتب رسالة للمريض" style="width:100%">@php $next = $patient->appointments()->where('date', '>=', today()->toDateString())->orderBy('date')->first(); @endphp{{ $next ? 'أهلاً '.$patient->name.'، موعدك في '.setting('clinic_name').' يوم '.$next->date.' الساعة '.substr((string) $next->time, 0, 5) : '' }}</textarea>
  <button class="btn primary" name="channel" value="whatsapp" formtarget="_blank">واتساب</button>
  <button class="btn" name="channel" value="email">إيميل</button>
</form>
<div class="grid" style="grid-template-columns:340px 1fr;align-items:start">
  <div class="stack">
    <div class="card profile-head" style="flex-direction:column;text-align:center">
      <span class="avatar lg" style="background:{{ $patient->color }}">{{ $patient->initial }}</span>
      <div><h2>{{ $patient->name }}</h2><div class="tags" style="justify-content:center"><span class="pill">{{ $patient->code }}</span><span class="pill">{{ $patient->gender==='male'?'ذكر':'أنثى' }}</span>@if($patient->age)<span class="pill">{{ $patient->age }} سنة</span>@endif @if($patient->blood_type)<span class="pill" style="background:#fee2e2;color:#b91c1c">{{ $patient->blood_type }}</span>@endif</div></div>
    </div>
    <div class="card"><div class="card-head"><h3><i class="bi bi-person-lines-fill"></i> بيانات التواصل</h3></div>
      <dl class="kv"><dt>الهاتف</dt><dd><span class="ltr">{{ $patient->phone ?: '—' }}</span></dd><dt>البريد</dt><dd>{{ $patient->email ?: '—' }}</dd><dt>العنوان</dt><dd>{{ $patient->address ?: '—' }}</dd><dt>طوارئ</dt><dd><span class="ltr">{{ $patient->emergency_contact ?: '—' }}</span></dd><dt>تاريخ الميلاد</dt><dd>{{ fdate($patient->birth_date) }}</dd></dl></div>
    <div class="card"><div class="card-head"><h3><i class="bi bi-heart-pulse"></i> معلومات طبية</h3></div>
      <dl class="kv"><dt>الحساسية</dt><dd>{{ $patient->allergies ?: 'لا يوجد' }}</dd><dt>أمراض مزمنة</dt><dd>{{ $patient->chronic_diseases ?: 'لا يوجد' }}</dd><dt>ملاحظات</dt><dd>{{ $patient->notes ?: '—' }}</dd></dl></div>
  </div>

  <div class="card">
    <div class="tabs-nav" data-tabs>
      <button data-tab="ap">المواعيد ({{ $patient->appointments->count() }})</button>
      @if($u->hasRole('doctor'))<button data-tab="rc">التقارير ({{ $patient->records->count() }})</button><button data-tab="rx">الوصفات ({{ $patient->prescriptions->count() }})</button>@endif
      @if($u->hasRole('receptionist'))<button data-tab="iv">الفواتير ({{ $patient->invoices->count() }})</button>@endif
    </div>
    <div class="mt">
      <div class="tab-panel" data-panel="ap">@if($patient->appointments->isEmpty())<div class="empty"><i class="bi bi-calendar-x"></i>لا توجد مواعيد</div>@else<div class="table-wrap"><table><thead><tr><th>التاريخ</th><th>الساعة</th><th>الطبيب</th><th>النوع</th><th>الحالة</th></tr></thead><tbody>
        @foreach($patient->appointments as $a)<tr><td>{{ fdate($a->date) }}</td><td>{{ ftime($a->time) }}</td><td>{{ $a->doctor?->name ?? '—' }}</td><td>{{ $a->type }}</td><td>{{ badge('status', $a->status) }}</td></tr>@endforeach</tbody></table></div>@endif</div>
      @if($u->hasRole('doctor'))
      <div class="tab-panel" data-panel="rc">@if($patient->records->isEmpty())<div class="empty"><i class="bi bi-clipboard2"></i>لا توجد تقارير</div>@else<div class="table-wrap"><table><thead><tr><th>التاريخ</th><th>التشخيص</th><th>الطبيب</th><th></th></tr></thead><tbody>
        @foreach($patient->records as $r)<tr><td>{{ fdate($r->visit_date) }}</td><td>{{ \Illuminate\Support\Str::limit($r->diagnosis, 50) ?: '—' }}</td><td>{{ $r->doctor?->name ?? '—' }}</td><td><a class="btn sm" href="{{ route('records.show', $r) }}">عرض</a></td></tr>@endforeach</tbody></table></div>@endif</div>
      <div class="tab-panel" data-panel="rx">@if($patient->prescriptions->isEmpty())<div class="empty"><i class="bi bi-capsule"></i>لا توجد وصفات</div>@else<div class="table-wrap"><table><thead><tr><th>التاريخ</th><th>التشخيص</th><th>الأدوية</th><th></th></tr></thead><tbody>
        @foreach($patient->prescriptions as $x)<tr><td>{{ fdate($x->date) }}</td><td>{{ \Illuminate\Support\Str::limit($x->diagnosis, 40) ?: '—' }}</td><td>{{ $x->items_count }}</td><td><a class="btn sm" href="{{ route('prescriptions.show', $x) }}">عرض / طباعة</a></td></tr>@endforeach</tbody></table></div>@endif</div>
      @endif
      @if($u->hasRole('receptionist'))
      <div class="tab-panel" data-panel="iv">@if($patient->invoices->isEmpty())<div class="empty"><i class="bi bi-receipt"></i>لا توجد فواتير</div>@else<div class="table-wrap"><table><thead><tr><th>الرقم</th><th>التاريخ</th><th>الإجمالي</th><th>المدفوع</th><th>الحالة</th><th></th></tr></thead><tbody>
        @foreach($patient->invoices as $i)<tr><td>{{ $i->number }}</td><td>{{ fdate($i->date) }}</td><td>{{ money($i->total) }}</td><td>{{ money($i->paid) }}</td><td>{{ badge('invoice_status', $i->status) }}</td><td><a class="btn sm" href="{{ route('invoices.show', $i) }}">عرض</a></td></tr>@endforeach</tbody></table></div>@endif</div>
      @endif
    </div>
  </div>
</div>
<style>@media(max-width:1000px){.content .grid[style*="340px"]{grid-template-columns:1fr!important}}</style>
@endsection
