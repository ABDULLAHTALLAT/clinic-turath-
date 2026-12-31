@extends('layouts.app')
@section('title', t('المرضى'))
@section('content')
<div class="page-head"><div><h1>{{ t('المرضى') }}</h1><p class="muted">{{ t('إدارة ملفات المرضى والبحث فيها') }}</p></div>
  <div class="actions"><a class="btn" href="{{ route('patients.export') }}"><i class="bi bi-file-earmark-spreadsheet"></i> {{ t('تصدير') }} Excel</a><a class="btn primary" href="{{ route('patients.create') }}"><i class="bi bi-person-plus-fill"></i> {{ t('مريض جديد') }}</a></div></div>
<form class="toolbar card p-search" method="GET" style="margin-bottom:16px">
  <input class="input" style="min-width:0;flex:1" name="q" value="{{ request('q') }}" placeholder="{{ t('بحث بالاسم أو الهاتف أو الكود') }}">
  <select name="gender" onchange="this.form.submit()"><option value="">{{ t('كل الأنواع') }}</option><option value="male" @selected(request('gender')==='male')>{{ t('ذكر') }}</option><option value="female" @selected(request('gender')==='female')>{{ t('أنثى') }}</option></select>
  <button class="btn"><i class="bi bi-search"></i> {{ t('بحث') }}</button>
</form>
@if($patients->isEmpty())<div class="card"><div class="empty"><i class="bi bi-people"></i>{{ t('لا يوجد مرضى مطابقين') }}</div></div>@else
<div class="p-grid">
  @foreach($patients as $p)
    @php $next = $p->appointments->first(); $n = wa_number($p->phone); @endphp
    <article class="p-card">
      <div class="p-head">
        <span class="avatar" style="background:{{ $p->color }}">{{ $p->initial }}</span>
        <div class="p-name"><a href="{{ route('patients.show', $p) }}">{{ $p->name }}</a><small>{{ $p->code }} • {{ $p->gender==='male' ? t('ذكر') : t('أنثى') }}@if($p->age) • {{ $p->age }} {{ t('سنة') }}@endif</small></div>
        <a class="btn ico sm" href="{{ route('patients.edit', $p) }}" title="{{ t('تعديل') }}"><i class="bi bi-pencil"></i></a>
      </div>
      <div class="p-body">
        <div class="p-row"><span>{{ t('الهاتف') }}</span><b class="ltr">{{ $p->phone ?: '—' }}</b></div>
        <div class="p-row"><span>{{ t('الموعد القادم') }}</span><b>@if($next){{ fdate($next->date) }} • {{ ftime($next->time) }}@else — @endif</b></div>
        <div class="p-row"><span>{{ t('آخر زيارة') }}</span><b>{{ fdate($p->last_visit) }}</b></div>
      </div>
      <div class="p-foot">
        @if($n)<a class="wa" href="https://wa.me/{{ $n }}" target="_blank" rel="noopener" title="{{ t('واتساب') }}"><i class="bi bi-whatsapp"></i></a>
          <a href="tel:+{{ $n }}" title="{{ t('اتصال') }}"><i class="bi bi-telephone-fill"></i></a>
        @else<span><i class="bi bi-whatsapp"></i></span><span><i class="bi bi-telephone-fill"></i></span>@endif
        <a href="{{ route('patients.calendar', $p) }}" title="{{ t('المواعيد') }}"><i class="bi bi-calendar3"></i></a>
        <a href="{{ route('patients.papers', $p) }}" title="{{ t('الروشتات والتحاليل والأشعة') }}"><i class="bi bi-file-earmark-medical"></i></a>
      </div>
    </article>
  @endforeach
</div>
{{ $patients->links() }}
@endif
@endsection
