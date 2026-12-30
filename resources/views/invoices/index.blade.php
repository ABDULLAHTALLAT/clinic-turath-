@extends('layouts.app')
@section('title', t('الفواتير'))
@section('content')
<div class="page-head"><div><h1>{{ t('الفواتير والمدفوعات') }}</h1><p class="muted">{{ t('متابعة الإيرادات والمبالغ المتبقية') }}</p></div><a class="btn primary" href="{{ route('invoices.create') }}"><i class="bi bi-receipt"></i> {{ t('فاتورة جديدة') }}</a></div>
<div class="grid g3" style="margin-bottom:18px">
  <div class="stat mini" style="--c:#3f4fa6"><span class="ico"><i class="bi bi-cash-stack"></i></span><div><b>{{ money($totals->t) }}</b><span>{{ t('إجمالي الفواتير') }}</span></div></div>
  <div class="stat mini" style="--c:#16a34a"><span class="ico"><i class="bi bi-check-circle-fill"></i></span><div><b>{{ money($totals->p) }}</b><span>{{ t('المحصّل') }}</span></div></div>
  <div class="stat mini" style="--c:#ef4444"><span class="ico"><i class="bi bi-hourglass-split"></i></span><div><b>{{ money($totals->t - $totals->p) }}</b><span>{{ t('المتبقي') }}</span></div></div>
</div>
<div class="card">
  <form class="toolbar" method="GET"><input class="input" name="q" value="{{ request('q') }}" placeholder="{{ t('رقم الفاتورة أو اسم المريض') }}" style="min-width:240px">
    <select name="status" onchange="this.form.submit()"><option value="">{{ t('كل الحالات') }}</option>@foreach(config('clinic.invoice_status') as $k=>$s)<option value="{{ $k }}" @selected(request('status')===$k)>{{ t($s[0]) }}</option>@endforeach</select><button class="btn"><i class="bi bi-search"></i> {{ t('بحث') }}</button></form>
  @if($invoices->isEmpty())<div class="empty"><i class="bi bi-receipt"></i>{{ t('لا توجد فواتير') }}</div>@else
  <div class="table-wrap"><table><thead><tr><th>{{ t('الرقم') }}</th><th>{{ t('المريض') }}</th><th>{{ t('التاريخ') }}</th><th>{{ t('الإجمالي') }}</th><th>{{ t('المدفوع') }}</th><th>{{ t('الحالة') }}</th><th></th></tr></thead><tbody>
  @foreach($invoices as $i)<tr><td><b>{{ $i->number }}</b></td><td>{{ $i->patient->name }}</td><td>{{ fdate($i->date) }}</td><td>{{ money($i->total) }}</td><td>{{ money($i->paid) }}</td><td>{{ badge('invoice_status', $i->status) }}</td>
    <td><div class="btn-row"><a class="btn ico" href="{{ route('invoices.show', $i) }}"><i class="bi bi-eye"></i></a><a class="btn ico" href="{{ route('invoices.edit', $i) }}"><i class="bi bi-pencil"></i></a>
    <form method="POST" action="{{ route('invoices.destroy', $i) }}" data-confirm="{{ t('حذف الفاتورة؟') }}">@csrf @method('DELETE')<button class="btn ico danger"><i class="bi bi-trash"></i></button></form></div></td></tr>@endforeach
  </tbody></table></div>{{ $invoices->links() }}@endif
</div>
@endsection
