@extends('layouts.app')
@section('title', t('المعامل'))
@section('content')
<div class="page-head"><div><h1>{{ t('المعامل') }}</h1><p class="muted">{{ t('أضف المعمل وابعتله الرابط، يرفع منه النتيجة على ملف المريض مباشرة.') }}</p></div></div>
<form class="card toolbar" method="post" action="{{ route('labs.store') }}" style="margin-bottom:16px">@csrf
  <input class="input" name="name" required placeholder="{{ t('اسم المعمل') }}" style="flex:1;min-width:0"><button class="btn primary">{{ t('إضافة معمل') }}</button></form>
<div class="p-grid">
  @foreach($labs as $lab)
    <article class="p-card" style="padding:16px;gap:10px">
      <div class="p-row"><b>{{ $lab->name }}</b><span>{{ $lab->active ? t('مفعّل') : t('موقوف') }}</span></div>
      <input class="input ltr" readonly value="{{ route('lab.show', $lab->token) }}" onclick="this.select()" style="width:100%">
      <div class="btn-row" style="flex-wrap:wrap">
        <a class="btn sm" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode(t('رابط رفع نتائج التحاليل').': '.route('lab.show', $lab->token)) }}"><i class="bi bi-whatsapp"></i> {{ t('إرسال الرابط') }}</a>
        <form method="post" action="{{ route('labs.toggle', $lab) }}">@csrf @method('PATCH')<button class="btn sm">{{ $lab->active ? t('إيقاف') : t('تفعيل') }}</button></form>
        <form method="post" action="{{ route('labs.renew', $lab) }}" data-confirm="{{ t('الرابط القديم هيتوقف. متأكد؟') }}">@csrf @method('PUT')<button class="btn sm">{{ t('رابط جديد') }}</button></form>
      </div>
    </article>
  @endforeach
</div>
@endsection
