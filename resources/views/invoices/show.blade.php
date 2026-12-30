@extends('layouts.app')
@section('title', 'فاتورة '.$invoice->number)
@section('content')
<div class="page-head no-print"><h1>فاتورة {{ $invoice->number }}</h1><div class="actions"><a class="btn" href="{{ route('invoices.index') }}"><i class="bi bi-arrow-right"></i> رجوع</a><a class="btn" href="{{ route('invoices.edit', $invoice) }}"><i class="bi bi-pencil"></i> تعديل</a><button class="btn primary" data-print><i class="bi bi-printer-fill"></i> طباعة</button></div></div>
<div class="sheet">
  <div class="sheet-head"><div><h2>{{ setting('clinic_name', config('app.name')) }}</h2><div style="color:#555">{{ setting('clinic_address') }} @if(setting('clinic_phone')) — <span class="ltr">{{ setting('clinic_phone') }}</span>@endif</div>@if(setting('tax_number'))<div style="color:#555">الرقم الضريبي: <span class="ltr">{{ setting('tax_number') }}</span></div>@endif @if($qr)<b>فاتورة ضريبية مبسطة</b>@endif</div><img src="{{ asset('images/logo.png') }}" alt=""></div>
  <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px"><div><b>فاتورة رقم:</b> {{ $invoice->number }}<br><b>التاريخ:</b> {{ fdate($invoice->date) }}</div><div style="text-align:left"><b>المريض:</b> {{ $invoice->patient->name }}<br><b>الكود:</b> {{ $invoice->patient->code }}</div></div>
  <table><thead><tr><th>#</th><th>الوصف</th><th>الكمية</th><th>السعر</th><th>الإجمالي</th></tr></thead><tbody>
    @foreach($invoice->items as $i => $it)<tr><td>{{ $i+1 }}</td><td>{{ $it->description }}</td><td>{{ $it->qty }}</td><td>{{ money($it->price) }}</td><td>{{ money($it->qty * $it->price) }}</td></tr>@endforeach</tbody></table>
  <div class="total-box" style="background:#eef1fa;color:#111"><div><span>الإجمالي الفرعي</span><b>{{ money($invoice->subtotal) }}</b></div><div><span>الخصم</span><b>{{ money($invoice->discount) }}</b></div>@if($invoice->tax_rate > 0)<div><span>ضريبة القيمة المضافة ({{ (float) $invoice->tax_rate }}%)</span><b>{{ money($invoice->tax_amount) }}</b></div>@endif<div class="big"><span>الإجمالي</span><b>{{ money($invoice->total) }}</b></div><div><span>المدفوع</span><b>{{ money($invoice->paid) }}</b></div><div><span>المتبقي</span><b style="color:#b91c1c">{{ money($invoice->remaining) }}</b></div></div>
  <p style="margin-top:14px"><b>الحالة:</b> {{ badge('invoice_status', $invoice->status) }} &nbsp; <b>طريقة الدفع:</b> {{ config('clinic.methods.'.$invoice->method) }}</p>
  @if($invoice->notes)<p><b>ملاحظات:</b> {{ $invoice->notes }}</p>@endif
  @if($qr)<div id="zatca-qr" data-qr="{{ $qr }}" style="display:flex;justify-content:center;margin-top:18px"></div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <script>(() => { const el = document.getElementById('zatca-qr'); new QRCode(el, { text: el.dataset.qr, width: 140, height: 140 }); })();</script>@endif
  <p style="text-align:center;color:#777;margin-top:26px;font-size:13px">{{ setting('footer_note') }}</p>
</div>
@if($invoice->remaining > 0)
<form class="card no-print mt" style="max-width:820px;margin-inline:auto" method="POST" action="{{ route('invoices.pay', $invoice) }}">@csrf
  <div class="card-head"><h3><i class="bi bi-cash-coin"></i> تسجيل دفعة</h3></div>
  <div class="form-grid" style="grid-template-columns:1fr 1fr auto;align-items:end">
    <x-field name="amount" label="المبلغ" type="number" step="0.001" min="0.001" :value="$invoice->remaining" required />
    <x-field name="method" label="طريقة الدفع" type="select" :options="config('clinic.methods')" :value="$invoice->method" required />
    <button class="btn primary"><i class="bi bi-check2"></i> تسجيل</button></div>
</form>@endif
@endsection
