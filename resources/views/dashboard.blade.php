@extends('layouts.app')
@section('title', 'الرئيسية')
@section('content')
@php
  $stIcon = ['confirmed'=>['bi-check-circle','ok'],'waiting'=>['bi-clock','wait'],'cancelled'=>['bi-x-circle','no'],'no_show'=>['bi-x-circle','no'],'pending'=>['bi-hourglass-split','pend'],'completed'=>['bi-check-circle-fill','done']];
  $ntIcon = ['success'=>'bi-check-lg','warning'=>'bi-clock-fill','danger'=>'bi-x-lg'];
@endphp
<div class="dash">
  <div class="stack">
    <section class="card hero">
      <div>
        <h2>{{ setting('welcome_text', 'قيادتك تبدأ من هنا... والعناية تبدأ بك') }}</h2>
        <p>كل أداة بين إيديك، وكل معلومة في مكانها... علشان تركز على اللي يهم: صحة المريض و مع كل زيارة، بتصنع فرق حقيقي. وده خطوتك الأولى ليوم منظم، رايق، ومليان ثقة.</p>
      </div>
      <svg class="hero-svg" viewBox="0 0 320 170" aria-hidden="true">
        <circle cx="160" cy="100" r="74" fill="#eef0f8"/>
        <path d="M182 14c-6-9-18-4-16 6 2 8 16 16 16 16s14-8 16-16c2-10-10-15-16-6z" fill="#3f4ca3" transform="translate(-6 -2)"/>
        <path d="M118 36h8M122 32v8" stroke="#3f4ca3" stroke-width="2.5" stroke-linecap="round"/>
        <g transform="translate(30 34)"><path d="M6 136v-46c0-20 14-30 30-30s30 10 30 30v46z" fill="#fff" stroke="#d5d9ec"/><path d="M24 62l12 30 12-30z" fill="#3f4ca3"/><circle cx="36" cy="38" r="16" fill="#f2c9a5"/><path d="M18 42c-5-26 8-34 18-34s24 8 18 36c-2-16-9-20-18-20s-14 6-18 18z" fill="#2b2230"/><rect x="-4" y="78" width="26" height="34" rx="3" fill="#e9ecf8" stroke="#c9cee6" transform="rotate(-10 9 95)"/></g>
        <g transform="translate(116 22)"><path d="M4 148v-52c0-22 16-34 34-34s34 12 34 34v52z" fill="#fff" stroke="#d5d9ec"/><path d="M26 66l12 32 12-32z" fill="#dfe3f3"/><path d="M28 70c0 22 10 26 10 26s10-4 10-26" fill="none" stroke="#3f4ca3" stroke-width="3"/><circle cx="38" cy="40" r="17" fill="#8d5a3b"/><path d="M21 38c0-16 8-22 17-22s17 6 17 22c-4-8-10-10-17-10s-13 2-17 10z" fill="#1c1517"/></g>
        <g transform="translate(206 30)"><path d="M4 140v-48c0-20 14-30 30-30s30 10 30 30v48z" fill="#3b6fd1"/><path d="M24 64l10 12 10-12z" fill="#2c57ab"/><circle cx="34" cy="38" r="16" fill="#f0c8a0"/><path d="M18 36c0-14 7-22 16-22s16 8 16 22c-4-7-9-9-16-9s-12 2-16 9z" fill="#3a2a22"/><rect x="40" y="86" width="34" height="26" rx="3" fill="#2a2f45"/></g>
      </svg>
    </section>

    <div class="grid g4">
      <div class="stat"><span class="ico"><i class="bi bi-people-fill"></i></span><b>{{ $stats['patients_today'] }}</b><span>عدد المرضى اليوم</span></div>
      <div class="stat"><span class="ico"><i class="bi bi-clock-history"></i></span><b>{{ $stats['upcoming'] }}</b><span>عدد المواعيد القادمة</span></div>
      <div class="stat"><span class="ico"><i class="bi bi-clipboard2-check-fill"></i></span><b>{{ $stats['reports'] }}</b><span>عدد التقارير الجديدة</span></div>
      <div class="stat"><span class="ico"><i class="bi bi-box-seam-fill"></i></span><b>{{ $stats['supply'] }}</b><span>عدد طلباتك للمخزن</span></div>
    </div>

    <section class="card dash-table">
      @if($todayAppointments->isEmpty())
        <div class="empty"><i class="bi bi-calendar-x"></i>لا توجد مواعيد اليوم<br><a class="btn primary sm mt" href="{{ route('appointments.create') }}">احجز موعد</a></div>
      @else
      <div class="table-wrap"><table>
        <thead><tr><th>المريض</th><th>الساعة</th><th>الاجراء</th><th>الحالة</th></tr></thead>
        <tbody>
        @foreach($todayAppointments as $a)
          @php $ic = $stIcon[$a->status] ?? ['bi-circle','wait']; @endphp
          <tr>
            <td><a href="{{ route('patients.show', $a->patient_id) }}"><b>{{ $a->patient->name }}</b></a></td>
            <td>{{ ftime($a->time) }}</td><td>{{ $a->type }}</td>
            <td><form method="POST" action="{{ route('appointments.status', $a) }}" class="st">@csrf @method('PATCH')
              <i class="bi {{ $ic[0] }} {{ $ic[1] }}"></i>
              <select name="status" class="status-select" onchange="this.form.submit()">
                @foreach(config('clinic.status') as $k => $s)<option value="{{ $k }}" @selected($a->status===$k)>{{ $s[0] }}</option>@endforeach
              </select></form></td>
          </tr>
        @endforeach
        </tbody></table></div>
      @endif
    </section>

    <div class="grid g4">
      <div class="stat mini" style="--c:#8b5cf6"><span class="ico"><i class="bi bi-person-lines-fill"></i></span><div><b>{{ $stats['patients'] }}</b><span>إجمالي المرضى</span></div></div>
      @if(auth()->user()->hasRole('receptionist'))<div class="stat mini" style="--c:#16a34a"><span class="ico"><i class="bi bi-cash-coin"></i></span><div><b>{{ money($stats['revenue']) }}</b><span>إيرادات الشهر</span></div></div>
      <div class="stat mini" style="--c:#ef4444"><span class="ico"><i class="bi bi-receipt"></i></span><div><b>{{ $stats['unpaid'] }}</b><span>فواتير غير مكتملة</span></div></div>@endif
      <div class="stat mini" style="--c:#f59e0b"><span class="ico"><i class="bi bi-exclamation-triangle-fill"></i></span><div><b>{{ $stats['low_stock'] }}</b><span>أصناف مخزون منخفض</span></div></div>
    </div>

    <div class="grid g3">
      <section class="card"><div class="card-head"><h3><i class="bi bi-bar-chart-fill"></i> الإيرادات (6 شهور)</h3></div><div class="chart-box"><canvas id="c-revenue"></canvas></div></section>
      <section class="card"><div class="card-head"><h3><i class="bi bi-graph-up"></i> المواعيد (7 أيام)</h3></div><div class="chart-box"><canvas id="c-days"></canvas></div></section>
      <section class="card"><div class="card-head"><h3><i class="bi bi-pie-chart-fill"></i> حالات الشهر</h3></div>
        @if(empty($charts['status']['data']))<div class="empty sm">لا توجد بيانات</div>@else<div class="chart-box"><canvas id="c-status"></canvas></div>@endif</section>
    </div>

    @if($lowStock->isNotEmpty())
    <section class="card"><div class="card-head"><h3><i class="bi bi-box-seam-fill"></i> مخزون منخفض</h3><a class="btn sm" href="{{ route('inventory.index', ['low'=>1]) }}">عرض الكل</a></div>
      <div class="n-list">@foreach($lowStock as $i)<a class="n-row warning" href="{{ route('inventory.edit', $i) }}"><i class="bi bi-exclamation-triangle-fill"></i><span>{{ $i->name }} — متبقي {{ $i->quantity }} {{ $i->unit }}</span></a>@endforeach</div></section>
    @endif
  </div>

  <aside class="side">
    <section class="card cal-card">
      <div class="cal-top"><i class="bi bi-calendar3"></i><span>Calendar</span></div>
      <div class="cal-nav"><span id="cal-title"></span><span class="arrows"><button id="cal-prev" aria-label="Previous"><i class="bi bi-caret-left-fill"></i></button><button id="cal-next" aria-label="Next"><i class="bi bi-caret-right-fill"></i></button></span></div>
      <div id="mini-cal" data-days='@json($calendarDays)' data-url="{{ route('appointments.index') }}"><div class="cal-grid" id="cal-grid"></div></div>
    </section>

    <section class="card nt">
      <h3>الإشعارات <i class="bi bi-bell"></i></h3>
      @forelse($notifications as $n)
        <a class="nt-row {{ $n->read_at ? '' : 'unread' }}" href="{{ route('notifications.read', $n) }}">
          @if(isset($ntIcon[$n->type]))<span class="nt-ico {{ $n->type }}"><i class="bi {{ $ntIcon[$n->type] }}"></i></span>@endif
          <span>{{ $n->title }}</span>
        </a>
      @empty<div class="empty sm">لا توجد إشعارات</div>@endforelse
    </section>
  </aside>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>initCharts(@json($charts));</script>
@endpush
