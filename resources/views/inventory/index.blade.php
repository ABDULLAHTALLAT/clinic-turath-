@extends('layouts.app')
@section('title', 'المخزون')
@section('content')
<div class="page-head"><div><h1>المخزون والمستلزمات</h1><p class="muted">متابعة الكميات والتنبيه عند النقص</p></div><div class="actions"><a class="btn" href="{{ route('supply.index') }}"><i class="bi bi-cart-plus"></i> طلبات التوريد</a><a class="btn primary" href="{{ route('inventory.create') }}"><i class="bi bi-plus-circle"></i> صنف جديد</a></div></div>
<div class="grid g3" style="margin-bottom:18px">
  <div class="stat mini" style="--c:#3f4fa6"><span class="ico"><i class="bi bi-boxes"></i></span><div><b>{{ $summary['count'] }}</b><span>عدد الأصناف</span></div></div>
  <a class="stat mini" style="--c:#ef4444" href="{{ route('inventory.index', ['low'=>1]) }}"><span class="ico"><i class="bi bi-exclamation-triangle-fill"></i></span><div><b>{{ $summary['low'] }}</b><span>أصناف منخفضة</span></div></a>
  <div class="stat mini" style="--c:#16a34a"><span class="ico"><i class="bi bi-cash-coin"></i></span><div><b>{{ money($summary['value']) }}</b><span>قيمة المخزون</span></div></div>
</div>
<div class="card">
  <form class="toolbar" method="GET"><input class="input" name="q" value="{{ request('q') }}" placeholder="اسم الصنف" style="min-width:220px">
    <select name="category" onchange="this.form.submit()"><option value="">كل التصنيفات</option>@foreach(config('clinic.categories') as $c)<option @selected(request('category')===$c)>{{ $c }}</option>@endforeach</select>
    <div class="checks"><label><input type="checkbox" name="low" value="1" @checked(request("low")) onchange="this.form.submit()"> المنخفضة فقط</label></div><button class="btn"><i class="bi bi-search"></i> بحث</button></form>
  @if($items->isEmpty())<div class="empty"><i class="bi bi-box-seam"></i>لا توجد أصناف</div>@else
  <div class="table-wrap"><table><thead><tr><th>الصنف</th><th>التصنيف</th><th>الكمية</th><th>الحد الأدنى</th><th>السعر</th><th></th></tr></thead><tbody>
  @foreach($items as $i)<tr>
    <td><b>{{ $i->name }}</b>@if($i->supplier)<small class="muted" style="display:block">{{ $i->supplier }}</small>@endif</td><td>{{ $i->category ?: '—' }}</td>
    <td><div style="display:flex;align-items:center;gap:10px"><b>{{ $i->quantity }}</b> <small class="muted">{{ $i->unit }}</small>@if($i->is_low)<span class="badge b-danger">منخفض</span>@endif</div>
      <div class="progress" style="margin-top:6px"><i class="{{ $i->is_low ? 'low' : '' }}" style="width:{{ min(100, $i->min_quantity ? ($i->quantity / ($i->min_quantity * 3)) * 100 : 100) }}%"></i></div></td>
    <td>{{ $i->min_quantity }}</td><td>{{ money($i->price) }}</td>
    <td><div class="btn-row">
      <form method="POST" action="{{ route('inventory.adjust', $i) }}">@csrf @method('PATCH')<input type="hidden" name="delta" value="-1"><button class="btn ico" title="نقص 1"><i class="bi bi-dash"></i></button></form>
      <form method="POST" action="{{ route('inventory.adjust', $i) }}">@csrf @method('PATCH')<input type="hidden" name="delta" value="1"><button class="btn ico" title="زيادة 1"><i class="bi bi-plus"></i></button></form>
      <a class="btn ico" title="تعديل" href="{{ route('inventory.edit', $i) }}"><i class="bi bi-pencil"></i></a>
      <form method="POST" action="{{ route('inventory.destroy', $i) }}" data-confirm="حذف الصنف؟">@csrf @method('DELETE')<button class="btn ico danger"><i class="bi bi-trash"></i></button></form></div></td></tr>@endforeach
  </tbody></table></div>{{ $items->links() }}@endif
</div>
@endsection
