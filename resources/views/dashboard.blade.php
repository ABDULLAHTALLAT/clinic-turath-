@extends('layouts.app')
@section('title', 'الرئيسية')
@section('content')
@php $u = auth()->user(); @endphp
<div class="dash">
  <div class="stack">
    <section class="card hero">
      <div>
        <h2>{{ setting('welcome_text', 'قيادتك تبدأ من هنا... والعناية تبدأ بك') }}</h2>
        <p>أهلاً {{ $u->name }}، عندك {{ $stats['patients_today'] }} موعد اليوم و{{ $stats['upcoming'] }} موعد قادم. يوم موفق!</p>
        <div class="hero-actions">
          <a class="btn primary" href="{{ route('appointments.create') }}"><i class="bi bi-calendar-plus"></i> حجز موعد</a>
          <a class="btn" href="{{ route('patients.create') }}"><i class="bi bi-person-plus"></i> مريض جديد</a>
          @if($u->hasRole('doctor'))<a class="btn" href="{{ route('prescriptions.create') }}"><i class="bi bi-capsule"></i> وصفة جديدة</a>@endif
          @if($u->hasRole('receptionist'))<a class="btn" href="{{ route('invoices.create') }}"><i class="bi bi-receipt"></i> فاتورة جديدة</a>@endif
        </div>
      </div>
      <div class="hero-art" aria-hidden="true"><span class="a"><i class="bi bi-heart-pulse-fill"></i></span><span class="b"><i class="bi bi-hospital-fill"></i></span><span class="c"><i class="bi bi-stethoscope"></i></span><span class="d"><i class="bi bi-plus-lg"></i></span></div>
    </section>

    <div class="grid g4">
      <div class="stat" style="--c:#3f4fa6"><span class="ico"><i class="bi bi-people-fill"></i></span><b>{{ $stats['patients_today'] }}</b><span>عدد المرضى اليوم</span></div>
      <div class="stat" style="--c:#0ea5e9"><span class="ico"><i class="bi bi-clock-history"></i></span><b>{{ $stats['upcoming'] }}</b><span>عدد المواعيد القادمة</span></div>
      <div class="stat" style="--c:#16a34a"><span class="ico"><i class="bi bi-capsule-pill"></i></span><b>{{ $stats['prescriptions'] }}</b><span>وصفات اليوم</span></div>
      <div class="stat" style="--c:#f59e0b"><span class="ico"><i class="bi bi-cart-plus-fill"></i></span><b>{{ $stats['supply'] }}</b><span>طلبات أدوات معلّقة</span></div>
    </div>

    <div class="grid g4">
      <div class="stat mini" style="--c:#8b5cf6"><span class="ico"><i class="bi bi-person-lines-fill"></i></span><div><b>{{ $stats['patients'] }}</b><span>إجمالي المرضى</span></div></div>
      @if($u->hasRole('receptionist'))<div class="stat mini" style="--c:#16a34a"><span class="ico"><i class="bi bi-cash-coin"></i></span><div><b>{{ money($stats['revenue']) }}</b><span>إيرادات الشهر</span></div></div>
      <div class="stat mini" style="--c:#ef4444"><span class="ico"><i class="bi bi-receipt"></i></span><div><b>{{ $stats['unpaid'] }}</b><span>فواتير غير مكتملة</span></div></div>@endif
      <div class="stat mini" style="--c:#f59e0b"><span class="ico"><i class="bi bi-exclamation-triangle-fill"></i></span><div><b>{{ $stats['low_stock'] }}</b><span>أصناف مخزون منخفض</span></div></div>
    </div>

    <section class="card">
      <div class="card-head"><h3><i class="bi bi-calendar-day"></i> مواعيد اليوم</h3><a class="btn sm" href="{{ route('appointments.index') }}">عرض الكل</a></div>
      @if($todayAppointments->isEmpty())
        <div class="empty"><i class="bi bi-calendar-x"></i>لا توجد مواعيد اليوم<br><a class="btn primary sm mt" href="{{ route('appointments.create') }}">احجز موعد</a></div>
      @else
      <div class="table-wrap"><table>
        <thead><tr><th>المريض</th><th>الساعة</th><th>الطبيب</th><th>الإجراء</th><th>الحالة</th></tr></thead>
        <tbody>
        @foreach($todayAppointments as $a)
          <tr>
            <td><a class="cell-user" href="{{ route('patients.show', $a->patient_id) }}"><span class="avatar sm">{{ mb_substr($a->patient->name,0,1) }}</span><b>{{ $a->patient->name }}</b></a></td>
            <td>{{ ftime($a->time) }}</td><td>{{ $a->doctor?->name ?? '—' }}</td><td>{{ $a->type }}</td>
            <td><form method="POST" action="{{ route('appointments.status', $a) }}">@csrf @method('PATCH')
              <select name="status" class="status-select s-{{ status_class($a->status) }}" onchange="this.form.submit()">
                @foreach(config('clinic.status') as $k => $s)<option value="{{ $k }}" @selected($a->status===$k)>{{ $s[0] }}</option>@endforeach
              </select></form></td>
          </tr>
        @endforeach
        </tbody></table></div>
      @endif
    </section>

    <div class="grid g2">
      <section class="card"><div class="card-head"><h3><i class="bi bi-bar-chart-fill"></i> الإيرادات (آخر 6 شهور)</h3></div><div class="chart-box"><canvas id="c-revenue"></canvas></div></section>
      <section class="card"><div class="card-head"><h3><i class="bi bi-graph-up"></i> المواعيد (آخر 7 أيام)</h3></div><div class="chart-box"><canvas id="c-days"></canvas></div></section>
    </div>
  </div>

  <aside class="side">
    <section class="card">
      <div class="cal-head"><button id="cal-next" aria-label="الشهر التالي"><i class="bi bi-chevron-right"></i></button><span id="cal-title"></span><button id="cal-prev" aria-label="الشهر السابق"><i class="bi bi-chevron-left"></i></button></div>
      <div id="mini-cal" data-days='@json($calendarDays)' data-url="{{ route('appointments.index') }}"><div class="cal-grid" id="cal-grid"></div></div>
    </section>

    <section class="card">
      <div class="card-head"><h3><i class="bi bi-pie-chart-fill"></i> حالات هذا الشهر</h3></div>
      @if(empty($charts['status']['data']))<div class="empty sm">لا توجد بيانات</div>@else<div class="chart-box" style="height:230px"><canvas id="c-status"></canvas></div>@endif
    </section>

    <section class="card">
      <div class="card-head"><h3><i class="bi bi-bell-fill"></i> الإشعارات</h3><a class="sm" style="color:var(--primary-2);font-weight:700" href="{{ route('notifications.index') }}">الكل</a></div>
      <div class="n-list">
        @forelse($notifications as $n)
          <a class="n-row {{ $n->type }} {{ $n->read_at ? '' : 'unread' }}" href="{{ route('notifications.read', $n) }}"><i class="bi {{ $n->icon }}"></i><span>{{ $n->title }}</span></a>
        @empty<div class="empty sm">لا توجد إشعارات</div>@endforelse
      </div>
    </section>

    @if($lowStock->isNotEmpty())
    <section class="card">
      <div class="card-head"><h3><i class="bi bi-box-seam-fill"></i> مخزون منخفض</h3></div>
      <div class="n-list">@foreach($lowStock as $i)<a class="n-row warning" href="{{ route('inventory.edit', $i) }}"><i class="bi bi-exclamation-triangle-fill"></i><span>{{ $i->name }} — متبقي {{ $i->quantity }}</span></a>@endforeach</div>
    </section>
    @endif
  </aside>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>initCharts(@json($charts));</script>
@endpush
