@extends('layouts.app')
@section('title', t('الرئيسية'))
@section('content')
@if(auth()->user()->hasRole('doctor'))
  @php $mySite = \App\Http\Controllers\SiteController::clinicSite(); @endphp
  <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:14px">
    @if($mySite)<a class="btn primary" href="{{ route('site.show', $mySite->slug) }}" target="_blank" rel="noopener"><i class="bi bi-globe2"></i> {{ t('زيارة موقعي') }}</a>@endif
    <a class="btn" href="{{ route('site.my') }}"><i class="bi bi-palette"></i> {{ $mySite ? t('تغيير تصميم الموقع') : t('اختيار تصميم الموقع') }}</a>
  </div>
@endif
@php
  $stIcon = ['confirmed'=>['bi-check-circle','ok'],'waiting'=>['bi-clock','wait'],'cancelled'=>['bi-x-circle','no'],'no_show'=>['bi-x-circle','no'],'pending'=>['bi-hourglass-split','pend'],'completed'=>['bi-check-circle-fill','done']];
  $ntIcon = ['success'=>'bi-check-lg','warning'=>'bi-clock-fill','danger'=>'bi-x-lg'];
@endphp
<div class="dash">
  <div class="stack">
    <section class="card hero">
      <div>
        <h2>{{ t(setting('welcome_text', 'قيادتك تبدأ من هنا... والعناية تبدأ بك')) }}</h2>
        <p>{{ t('كل أداة بين إيديك، وكل معلومة في مكانها... علشان تركز على اللي يهم: صحة المريض و مع كل زيارة، بتصنع فرق حقيقي. وده خطوتك الأولى ليوم منظم، رايق، ومليان ثقة.') }}</p>
      </div>
      <img class="hero-svg" src="{{ asset('images/team.png') }}?v=2" alt="" style="height:190px;width:auto;object-fit:contain">
    </section>

    <div class="grid g4">
      <div class="stat"><span class="ico"><i class="bi bi-people-fill"></i></span><b>{{ $stats['patients_today'] }}</b><span>{{ t('عدد المرضى اليوم') }}</span></div>
      <div class="stat"><span class="ico"><i class="bi bi-clock-history"></i></span><b>{{ $stats['upcoming'] }}</b><span>{{ t('عدد المواعيد القادمة') }}</span></div>
      <div class="stat"><span class="ico"><i class="bi bi-clipboard2-check-fill"></i></span><b>{{ $stats['reports'] }}</b><span>{{ t('عدد التقارير الجديدة') }}</span></div>
      <div class="stat"><span class="ico"><i class="bi bi-box-seam-fill"></i></span><b>{{ $stats['supply'] }}</b><span>{{ t('عدد طلباتك للمخزن') }}</span></div>
    </div>

    <section class="card dash-table">
      @if($todayAppointments->isEmpty())
        <div class="empty"><i class="bi bi-calendar-x"></i>{{ t('لا توجد مواعيد اليوم') }}<br><a class="btn primary sm mt" href="{{ route('appointments.create') }}">{{ t('احجز موعد') }}</a></div>
      @else
      <div class="table-wrap"><table>
        <thead><tr><th>{{ t('المريض') }}</th><th>{{ t('الساعة') }}</th><th>{{ t('الاجراء') }}</th><th>{{ t('الحالة') }}</th></tr></thead>
        <tbody>
        @foreach($todayAppointments as $a)
          @php $ic = $stIcon[$a->status] ?? ['bi-circle','wait']; @endphp
          <tr>
            <td><a href="{{ route('patients.show', $a->patient_id) }}"><b>{{ $a->patient->name }}</b></a></td>
            <td>{{ ftime($a->time) }}</td><td>{{ t($a->type) }}</td>
            <td><form method="POST" action="{{ route('appointments.status', $a) }}" class="st">@csrf @method('PATCH')
              <i class="bi {{ $ic[0] }} {{ $ic[1] }}"></i>
              <select name="status" class="status-select" onchange="this.form.submit()">
                @foreach(config('clinic.status') as $k => $s)<option value="{{ $k }}" @selected($a->status===$k)>{{ t($s[0]) }}</option>@endforeach
              </select></form></td>
          </tr>
        @endforeach
        </tbody></table></div>
      @endif
    </section>

    <div class="grid g4">
      <div class="stat mini" style="--c:#8b5cf6"><span class="ico"><i class="bi bi-person-lines-fill"></i></span><div><b>{{ $stats['patients'] }}</b><span>{{ t('إجمالي المرضى') }}</span></div></div>
      @if(auth()->user()->hasRole('receptionist'))<div class="stat mini" style="--c:#16a34a"><span class="ico"><i class="bi bi-cash-coin"></i></span><div><b>{{ money($stats['revenue']) }}</b><span>{{ t('إيرادات الشهر') }}</span></div></div>
      <div class="stat mini" style="--c:#ef4444"><span class="ico"><i class="bi bi-receipt"></i></span><div><b>{{ $stats['unpaid'] }}</b><span>{{ t('فواتير غير مكتملة') }}</span></div></div>@endif
      <div class="stat mini" style="--c:#f59e0b"><span class="ico"><i class="bi bi-exclamation-triangle-fill"></i></span><div><b>{{ $stats['low_stock'] }}</b><span>{{ t('أصناف مخزون منخفض') }}</span></div></div>
    </div>

    <div class="grid g3">
      <section class="card"><div class="card-head"><h3><i class="bi bi-bar-chart-fill"></i> {{ t('الإيرادات (6 شهور)') }}</h3></div><div class="chart-box"><canvas id="c-revenue"></canvas></div></section>
      <section class="card"><div class="card-head"><h3><i class="bi bi-graph-up"></i> {{ t('المواعيد (7 أيام)') }}</h3></div><div class="chart-box"><canvas id="c-days"></canvas></div></section>
      <section class="card"><div class="card-head"><h3><i class="bi bi-pie-chart-fill"></i> {{ t('حالات الشهر') }}</h3></div>
        @if(empty($charts['status']['data']))<div class="empty sm">{{ t('لا توجد بيانات') }}</div>@else<div class="chart-box"><canvas id="c-status"></canvas></div>@endif</section>
    </div>

    @if($lowStock->isNotEmpty())
    <section class="card"><div class="card-head"><h3><i class="bi bi-box-seam-fill"></i> {{ t('مخزون منخفض') }}</h3><a class="btn sm" href="{{ route('inventory.index', ['low'=>1]) }}">{{ t('عرض الكل') }}</a></div>
      <div class="n-list">@foreach($lowStock as $i)<a class="n-row warning" href="{{ route('inventory.edit', $i) }}"><i class="bi bi-exclamation-triangle-fill"></i><span>{{ $i->name }} — {{ t('متبقي') }} {{ $i->quantity }} {{ $i->unit }}</span></a>@endforeach</div></section>
    @endif
  </div>

  <aside class="side">
    <section class="card cal-card">
      <div class="cal-top"><i class="bi bi-calendar3"></i><span>Calendar</span></div>
      <div class="cal-nav"><span id="cal-title"></span><span class="arrows"><button id="cal-prev" aria-label="Previous"><i class="bi bi-caret-left-fill"></i></button><button id="cal-next" aria-label="Next"><i class="bi bi-caret-right-fill"></i></button></span></div>
      <div id="mini-cal" data-days='@json($calendarDays)' data-url="{{ route('appointments.index') }}"><div class="cal-grid" id="cal-grid"></div></div>
    </section>

    <section class="card nt">
      <h3>{{ t('الإشعارات') }} <i class="bi bi-bell"></i></h3>
      @forelse($notifications as $n)
        <a class="nt-row {{ $n->read_at ? '' : 'unread' }}" href="{{ route('notifications.read', $n) }}">
          @if(isset($ntIcon[$n->type]))<span class="nt-ico {{ $n->type }}"><i class="bi {{ $ntIcon[$n->type] }}"></i></span>@endif
          <span>{{ t($n->title) }}</span>
        </a>
      @empty<div class="empty sm">{{ t('لا توجد إشعارات') }}</div>@endforelse
    </section>
  </aside>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>initCharts(@json($charts));</script>
@endpush
