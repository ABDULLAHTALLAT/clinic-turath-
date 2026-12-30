@extends('layouts.app')
@section('title', $invoice->exists ? t('تعديل فاتورة') : t('فاتورة جديدة'))
@section('content')
<div class="page-head"><h1>{{ $invoice->exists ? t('تعديل الفاتورة ').$invoice->number : t('فاتورة جديدة') }}</h1><a class="btn" href="{{ route('invoices.index') }}"><i class="bi bi-arrow-right"></i> {{ t('رجوع') }}</a></div>
@php $oldItems = old('items'); $rowsData = $oldItems ? collect($oldItems)->values() : collect($rows); @endphp
<form class="card" method="POST" action="{{ $invoice->exists ? route('invoices.update', $invoice) : route('invoices.store') }}">
  @csrf @if($invoice->exists) @method('PUT') @endif
  <input type="hidden" name="appointment_id" value="{{ old('appointment_id', $invoice->appointment_id) }}">
  <div class="form-grid">
    <x-field name="patient_id" :label="t('المريض')" type="select" :options="$patients" :value="$invoice->patient_id" required />
    <x-field name="date" :label="t('التاريخ')" type="date" :value="$invoice->date" required />
  </div>
  <div class="card-head mt"><h3><i class="bi bi-list-check"></i> {{ t('البنود') }}</h3></div>
  @error('items')<div class="err" style="margin-bottom:8px">{{ $message }}</div>@enderror
  <div>
    <div data-rows><div class="rows">
      @foreach($rowsData as $i => $row)
      <div class="row-item row-inv">
        <input name="items[{{ $i }}][description]" placeholder="{{ t('الوصف (كشف، تحاليل، إجراء...)') }}" value="{{ $row['description'] ?? '' }}">
        <input type="number" min="1" name="items[{{ $i }}][qty]" placeholder="{{ t('الكمية') }}" value="{{ $row['qty'] ?? 1 }}">
        <input type="number" step="0.001" min="0" name="items[{{ $i }}][price]" placeholder="{{ t('السعر') }}" value="{{ $row['price'] ?? '' }}">
        <span class="muted sm">{{ setting('currency', country('currency')) }}</span>
        <button type="button" class="btn ico danger" data-remove-row><i class="bi bi-x-lg"></i></button>
      </div>@endforeach
    </div></div>
    <template><div class="row-item row-inv">
      <input name="items[__i__][description]" placeholder="{{ t('الوصف (كشف، تحاليل، إجراء...)') }}"><input type="number" min="1" name="items[__i__][qty]" value="1"><input type="number" step="0.001" min="0" name="items[__i__][price]" placeholder="{{ t('السعر') }}">
      <span class="muted sm">{{ setting('currency', country('currency')) }}</span><button type="button" class="btn ico danger" data-remove-row><i class="bi bi-x-lg"></i></button></div></template>
    <button type="button" class="btn mt" data-add-row><i class="bi bi-plus-circle"></i> {{ t('إضافة بند') }}</button>
  </div>
  <div class="form-grid mt">
    <x-field name="discount" :label="t('الخصم')" type="number" step="0.001" min="0" :value="$invoice->discount ?? 0" />
    <x-field name="tax_rate" :label="t('ضريبة القيمة المضافة %')" type="number" step="0.01" min="0" :value="$invoice->exists ? $invoice->tax_rate : setting('tax_rate', country('tax_rate'))" />
    <x-field name="paid" :label="t('المبلغ المدفوع الآن')" type="number" step="0.001" min="0" :value="$invoice->paid ?? 0" />
    <x-field name="method" :label="t('طريقة الدفع')" type="select" :options="array_map('t', config('clinic.methods'))" :value="$invoice->method" required />
    <x-field name="notes" :label="t('ملاحظات')" :value="$invoice->notes" />
  </div>
  <div class="total-box" data-decimals="{{ country('decimals') }}"><div><span>{{ t('الإجمالي الفرعي') }}</span><b data-sub>0.00</b></div><div><span>{{ t('الخصم') }}</span><b data-disc>0.00</b></div><div><span>{{ t('الضريبة') }}</span><b data-tax>0.00</b></div><div class="big"><span>{{ t('الإجمالي') }}</span><b data-total>0.00</b></div></div>
  <div class="form-actions"><a class="btn" href="{{ route('invoices.index') }}">{{ t('إلغاء') }}</a><button class="btn primary"><i class="bi bi-check2-circle"></i> {{ t('حفظ الفاتورة') }}</button></div>
</form>
@endsection
