<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'لوحة التحكم') — {{ setting('clinic_name', config('app.name')) }}</title>
<link rel="icon" href="{{ asset('images/icon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}?v=5" rel="stylesheet">
<script>document.documentElement.dataset.theme = localStorage.getItem('theme') || 'light'</script>
</head>
<body>
@php
$u = auth()->user();
$nav = [
  ['dashboard', 'الرئيسية', 'bi-house-door-fill', 'dashboard', null],
  ['patients.index', 'المرضى', 'bi-person-heart', 'patients*', null],
  ['appointments.index', 'المواعيد', 'bi-calendar2-week-fill', 'appointments*', null],
  ['records.index', 'التقارير الطبية', 'bi-clipboard2-pulse-fill', 'records*', 'doctor'],
  ['prescriptions.index', 'الوصفات الطبية', 'bi-capsule-pill', 'prescriptions*', 'doctor'],
  ['invoices.index', 'الفواتير', 'bi-receipt-cutoff', 'invoices*', 'receptionist'],
  ['inventory.index', 'المخزون', 'bi-box-seam-fill', 'inventory*', null],
  ['supply.index', 'طلب أدوات', 'bi-heart-pulse-fill', 'supply*', null],
  ['doctors.index', 'الأطباء', 'bi-person-badge-fill', 'doctors*', 'admin'],
  ['users.index', 'المستخدمون', 'bi-shield-lock-fill', 'users*', 'admin'],
  ['notifications.index', 'الإشعارات', 'bi-bell-fill', 'notifications*', null],
  ...(clinic_id() === 1 ? [['inbox', 'رسائل الموقع', 'bi-envelope', 'inbox*', 'admin']] : []),
  ['site.my', 'تصميم موقع العيادة', 'bi-globe2', 'my-site*', 'doctor'],
  ['settings.edit', 'الإعدادات', 'bi-gear-fill', 'settings*', 'admin'],
];
@endphp
<div class="shell">
  <aside class="sidebar">
    <a class="brand" href="{{ route('dashboard') }}"><img src="{{ asset(setting('clinic_logo', 'images/logo-light.png')) }}" alt="{{ setting('clinic_name', 'Turath Med') }}" style="max-height:70px;object-fit:contain"></a>
    <div class="clinic-name">{{ setting('clinic_name', config('app.name')) }}</div>
    <nav class="nav">
      @foreach($nav as $n)
        @if(!$n[4] || $u->hasRole($n[4]))
          <a href="{{ route($n[0]) }}" class="{{ request()->routeIs($n[3]) ? 'active' : '' }}">
            <i class="bi {{ $n[2] }}"></i><span>{{ $n[1] }}</span>
            @if($n[0]==='notifications.index' && $notifUnread)<em class="count">{{ $notifUnread }}</em>@endif
          </a>
        @endif
      @endforeach
    </nav>
    <div class="side-foot">TurathCode © {{ date('Y') }}</div>
  </aside>

  <div class="main">
    <header class="topbar">
      <button class="icon-btn menu-btn" data-toggle-nav aria-label="القائمة"><i class="bi bi-list"></i></button>
      <div class="dropdown">
        <button class="icon-btn bell" data-dd aria-label="الإشعارات"><i class="bi bi-bell-fill"></i>@if($notifUnread)<span class="dot">{{ $notifUnread }}</span>@endif</button>
        <div class="menu right wide">
          <div class="head"><span>الإشعارات</span>
            <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="sm" style="width:auto;padding:0;color:var(--primary-2)">تحديد الكل كمقروء</button></form></div>
          @forelse($notifLatest as $n)
            <a class="n-item" href="{{ route('notifications.read', $n) }}"><i class="bi {{ $n->icon }} {{ $n->read_at ? 'muted' : '' }}" style="color:var(--{{ $n->type==='danger'?'danger':($n->type==='success'?'success':($n->type==='warning'?'warning':'info')) }})"></i>
              <span><b class="sm">{{ $n->title }}</b><small>{{ $n->created_at->diffForHumans() }}</small></span></a>
          @empty <div class="empty sm">لا توجد إشعارات</div> @endforelse
          <a href="{{ route('notifications.index') }}" style="justify-content:center;color:var(--primary-2);font-weight:700">عرض الكل</a>
        </div>
      </div>
      <form class="search" action="{{ route('search') }}">
        <i class="bi bi-search"></i>
        <input type="search" name="q" value="{{ request('q') && request()->routeIs('search') ? request('q') : '' }}" placeholder="بحث">
      </form>
      <button class="icon-btn" data-theme-toggle aria-label="الوضع الليلي"><i class="bi bi-moon-stars-fill"></i></button>
      <div class="dropdown">
        <div class="user-chip" data-dd>
          <b>{{ $u->name }}</b>
          <span class="avatar">{{ $u->initial }}</span>
        </div>
        <div class="menu narrow">
          <a href="{{ route('profile.edit') }}"><i class="bi bi-person-circle"></i> ملفي الشخصي <small class="muted">({{ config('clinic.roles.'.$u->role) }})</small></a>
          <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><i class="bi bi-box-arrow-right"></i> تسجيل الخروج</button></form>
        </div>
      </div>
    </header>

    <main class="content">
      @if(session('success'))<div class="alert success"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>@endif
      @if(session('error'))<div class="alert error"><i class="bi bi-x-circle-fill"></i>{{ session('error') }}</div>@endif
      @if($errors->any() && !$errors->has('time') && $errors->count() > 3)<div class="alert error"><i class="bi bi-exclamation-circle-fill"></i>يوجد أخطاء في البيانات المدخلة، راجع الحقول المظللة.</div>@endif
      @yield('content')
    </main>
  </div>
</div>
<script src="{{ asset('js/app.js') }}?v=1"></script>
<script>(function(){var b=document.querySelector('[data-theme-toggle]');if(b&&document.documentElement.dataset.theme==='dark')b.innerHTML='<i class="bi bi-sun-fill"></i>'})()</script>
@stack('scripts')
</body>
</html>
