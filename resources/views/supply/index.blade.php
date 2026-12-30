@extends('layouts.app')
@section('title', t('طلب أدوات'))
@section('content')
@php $isAdmin = auth()->user()->hasRole('admin'); @endphp
<div class="page-head"><div><h1>{{ t('طلب أدوات') }}</h1><p class="muted">{{ t('اطلب مستلزمات جديدة من المخزون أو من خارجه وتابع حالة الطلب') }}</p></div></div>
<div class="grid" style="grid-template-columns:360px 1fr;align-items:start">
  <form class="card" method="POST" action="{{ route('supply.store') }}">@csrf
    <div class="card-head"><h3><i class="bi bi-cart-plus-fill"></i> {{ t('طلب جديد') }}</h3></div>
    <div class="form-grid" style="grid-template-columns:1fr">
      <div class="field"><label>{{ t('الصنف من المخزون') }}</label><select name="inventory_item_id"><option value="">— {{ t('أو اكتب اسماً مختلفاً') }} —</option>@foreach($items as $i)<option value="{{ $i->id }}" @selected(old('inventory_item_id', request('item'))==$i->id)>{{ $i->name }} ({{ t('متاح') }} {{ $i->quantity }} {{ $i->unit }})</option>@endforeach</select></div>
      <x-field name="item_name" :label="t('اسم الأداة (لو غير موجودة)')" />
      <x-field name="quantity" :label="t('الكمية')" type="number" min="1" :value="1" required />
      <x-field name="notes" :label="t('ملاحظات')" type="textarea" />
    </div>
    <div class="form-actions"><button class="btn primary block"><i class="bi bi-send-fill"></i> {{ t('إرسال الطلب') }}</button></div>
  </form>
  <div class="card">
    <div class="tabs-nav" style="margin-bottom:16px"><a class="{{ request('status') ? '' : 'on' }}" href="{{ route('supply.index') }}">{{ t('الكل') }}</a>@foreach(config('clinic.supply_status') as $k=>$s)<a class="{{ request('status')===$k ? 'on' : '' }}" href="{{ route('supply.index', ['status'=>$k]) }}">{{ t($s[0]) }}</a>@endforeach</div>
    @if($requests->isEmpty())<div class="empty"><i class="bi bi-cart-x"></i>{{ t('لا توجد طلبات') }}</div>@else
    <div class="table-wrap"><table><thead><tr><th>{{ t('الأداة') }}</th><th>{{ t('الكمية') }}</th><th>{{ t('بواسطة') }}</th><th>{{ t('التاريخ') }}</th><th>{{ t('الحالة') }}</th>@if($isAdmin)<th></th>@endif</tr></thead><tbody>
    @foreach($requests as $r)<tr><td><b>{{ $r->item_name }}</b>@if($r->notes)<small class="muted" style="display:block">{{ $r->notes }}</small>@endif</td><td>{{ $r->quantity }} {{ $r->item?->unit }}</td><td>{{ $r->user?->name ?? '—' }}</td><td>{{ $r->created_at->format('Y/m/d') }}</td><td>{{ badge('supply_status', $r->status) }}</td>
      @if($isAdmin)<td><div class="btn-row">
        @if($r->status==='pending')
          <form method="POST" action="{{ route('supply.update', $r) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn sm"><i class="bi bi-check2"></i> {{ t('موافقة') }}</button></form>
          <form method="POST" action="{{ route('supply.update', $r) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn sm danger"><i class="bi bi-x"></i></button></form>
        @elseif($r->status==='approved')
          <form method="POST" action="{{ route('supply.update', $r) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="received"><button class="btn sm primary"><i class="bi bi-box-arrow-in-down"></i> {{ t('تم الاستلام') }}</button></form>
        @endif
        <form method="POST" action="{{ route('supply.destroy', $r) }}" data-confirm="{{ t('حذف الطلب؟') }}">@csrf @method('DELETE')<button class="btn ico sm danger"><i class="bi bi-trash"></i></button></form></div></td>@endif</tr>@endforeach
    </tbody></table></div>{{ $requests->links() }}@endif
  </div>
</div>
<style>@media(max-width:1000px){.content .grid[style*="360px"]{grid-template-columns:1fr!important}}</style>
@endsection
