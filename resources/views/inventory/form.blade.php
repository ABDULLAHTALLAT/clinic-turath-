@extends('layouts.app')
@section('title', $item->exists ? 'تعديل صنف' : 'صنف جديد')
@section('content')
<div class="page-head"><h1>{{ $item->exists ? 'تعديل الصنف' : 'إضافة صنف للمخزون' }}</h1><a class="btn" href="{{ route('inventory.index') }}"><i class="bi bi-arrow-right"></i> رجوع</a></div>
<form class="card" method="POST" action="{{ $item->exists ? route('inventory.update', $item) : route('inventory.store') }}">
  @csrf @if($item->exists) @method('PUT') @endif
  <div class="form-grid">
    <x-field name="name" label="اسم الصنف" :value="$item->name" required />
    <x-field name="category" label="التصنيف" type="select" :options="array_combine(config('clinic.categories'), config('clinic.categories'))" :value="$item->category" />
    <x-field name="quantity" label="الكمية الحالية" type="number" min="0" :value="$item->quantity" required />
    <x-field name="unit" label="الوحدة" :value="$item->unit" required />
    <x-field name="min_quantity" label="الحد الأدنى (للتنبيه)" type="number" min="0" :value="$item->min_quantity" required />
    <x-field name="price" label="سعر الوحدة" type="number" step="0.001" min="0" :value="$item->price" />
    <x-field name="supplier" label="المورد" :value="$item->supplier" span="2" />
  </div>
  <div class="form-actions"><a class="btn" href="{{ route('inventory.index') }}">إلغاء</a><button class="btn primary"><i class="bi bi-check2-circle"></i> حفظ</button></div>
</form>
@endsection
