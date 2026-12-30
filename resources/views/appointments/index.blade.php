@extends('layouts.app')
@section('title', t('المواعيد'))
@section('content')
<div class="page-head"><div><h1>{{ t('المواعيد') }}</h1><p class="muted">{{ t('حجز ومتابعة مواعيد المرضى') }}</p></div><a class="btn primary" href="{{ route('appointments.create') }}"><i class="bi bi-calendar-plus"></i> {{ t('حجز موعد') }}</a></div>
<div class="card">
  <div class="tabs-nav" style="margin-bottom:16px">
    @foreach(['today'=>t('اليوم'),'upcoming'=>t('القادمة'),'all'=>t('الكل')] as $k => $l)<a class="{{ $scope===$k && !request('date') ? 'on' : '' }}" href="{{ route('appointments.index', ['scope'=>$k]) }}">{{ $l }}</a>@endforeach
  </div>
  <form class="toolbar" method="GET"><input type="hidden" name="scope" value="{{ $scope }}">
    <input class="input" name="q" value="{{ request('q') }}" placeholder="{{ t('اسم أو هاتف المريض') }}" style="min-width:220px">
    <input class="input" type="date" name="date" value="{{ request('date') }}" style="min-width:160px">
    <select name="doctor_id"><option value="">{{ t('كل الأطباء') }}</option>@foreach($doctors as $id => $n)<option value="{{ $id }}" @selected(request('doctor_id')==$id)>{{ $n }}</option>@endforeach</select>
    <select name="status"><option value="">{{ t('كل الحالات') }}</option>@foreach(config('clinic.status') as $k => $s)<option value="{{ $k }}" @selected(request('status')===$k)>{{ t($s[0]) }}</option>@endforeach</select>
    <button class="btn"><i class="bi bi-funnel"></i> {{ t('تصفية') }}</button>
  </form>
  @if($appointments->isEmpty())<div class="empty"><i class="bi bi-calendar-x"></i>{{ t('لا توجد مواعيد') }}</div>@else
  <div class="table-wrap"><table>
    <thead><tr><th>{{ t('المريض') }}</th><th>{{ t('التاريخ') }}</th><th>{{ t('الساعة') }}</th><th>{{ t('الطبيب') }}</th><th>{{ t('الإجراء') }}</th><th>{{ t('الحالة') }}</th><th></th></tr></thead>
    <tbody>@foreach($appointments as $a)<tr>
      <td><a class="cell-user" href="{{ route('patients.show', $a->patient_id) }}"><span class="avatar sm">{{ mb_substr($a->patient->name,0,1) }}</span><span><b>{{ $a->patient->name }}</b><small><span class="ltr">{{ $a->patient->phone }}</span></small></span></a></td>
      <td>{{ fdate($a->date) }}</td><td>{{ ftime($a->time) }}</td><td>{{ $a->doctor?->name ?? '—' }}</td><td>{{ t($a->type) }}</td>
      <td><form method="POST" action="{{ route('appointments.status', $a) }}">@csrf @method('PATCH')<select name="status" class="status-select s-{{ status_class($a->status) }}" onchange="this.form.submit()">@foreach(config('clinic.status') as $k => $s)<option value="{{ $k }}" @selected($a->status===$k)>{{ t($s[0]) }}</option>@endforeach</select></form></td>
      <td><div class="btn-row">
        @if(auth()->user()->hasRole('receptionist') && $a->status==='completed' && !$a->invoice)<a class="btn ico" title="{{ t('إنشاء فاتورة') }}" href="{{ route('invoices.create', ['appointment_id'=>$a->id]) }}"><i class="bi bi-receipt"></i></a>@endif
        @if(auth()->user()->hasRole('doctor'))<a class="btn ico" title="{{ t('وصفة') }}" href="{{ route('prescriptions.create', ['patient_id'=>$a->patient_id]) }}"><i class="bi bi-capsule"></i></a>@endif
        <a class="btn ico" href="{{ route('appointments.edit', $a) }}" title="{{ t('تعديل') }}"><i class="bi bi-pencil"></i></a>
        <form method="POST" action="{{ route('appointments.destroy', $a) }}" data-confirm="{{ t('حذف الموعد؟') }}">@csrf @method('DELETE')<button class="btn ico danger" title="{{ t('حذف') }}"><i class="bi bi-trash"></i></button></form></div></td>
    </tr>@endforeach</tbody></table></div>
  {{ $appointments->links() }}@endif
</div>
@endsection
