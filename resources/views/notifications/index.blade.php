@extends('layouts.app')
@section('title', t('الإشعارات'))
@section('content')
<div class="page-head"><div><h1>{{ t('الإشعارات') }}</h1><p class="muted">{{ t('كل التحديثات والتنبيهات') }}</p></div>
  <div class="actions"><form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="btn"><i class="bi bi-check2-all"></i> {{ t('تحديد الكل كمقروء') }}</button></form>
  <form method="POST" action="{{ route('notifications.clear') }}" data-confirm="{{ t('حذف الإشعارات المقروءة؟') }}">@csrf @method('DELETE')<button class="btn danger"><i class="bi bi-trash"></i> {{ t('حذف المقروءة') }}</button></form></div></div>
<div class="card"><div class="n-list">
  @forelse($notifications as $n)
    <a class="n-row {{ $n->type }} {{ $n->read_at ? '' : 'unread' }}" href="{{ route('notifications.read', $n) }}" style="padding:14px 16px"><i class="bi {{ $n->icon }}" style="font-size:24px"></i>
      <span style="flex:1"><b>{{ t($n->title) }}</b>@if($n->body)<small class="muted" style="display:block;font-weight:400">{{ $n->body }}</small>@endif</span><small class="muted">{{ $n->created_at->diffForHumans() }}</small></a>
  @empty<div class="empty"><i class="bi bi-bell-slash"></i>{{ t('لا توجد إشعارات') }}</div>@endforelse
</div>{{ $notifications->links() }}</div>
@endsection
