@extends('layouts.app')
@section('title', t('الوصفات الطبية'))
@section('content')
<div class="page-head"><div><h1>{{ t('الوصفات الطبية') }}</h1><p class="muted">{{ t('الروشتات الصادرة للمرضى') }}</p></div><a class="btn primary" href="{{ route('prescriptions.create') }}"><i class="bi bi-capsule"></i> {{ t('وصفة جديدة') }}</a></div>
<div class="card">
  <form class="toolbar" method="GET"><input class="input" name="q" value="{{ request('q') }}" placeholder="{{ t('اسم المريض أو الكود') }}" style="min-width:240px">
    <select name="doctor_id" onchange="this.form.submit()"><option value="">{{ t('كل الأطباء') }}</option>@foreach($doctors as $id=>$n)<option value="{{ $id }}" @selected(request('doctor_id')==$id)>{{ $n }}</option>@endforeach</select><button class="btn"><i class="bi bi-search"></i> {{ t('بحث') }}</button></form>
  @if($prescriptions->isEmpty())<div class="empty"><i class="bi bi-capsule"></i>{{ t('لا توجد وصفات') }}</div>@else
  <div class="table-wrap"><table><thead><tr><th>{{ t('المريض') }}</th><th>{{ t('التاريخ') }}</th><th>{{ t('الطبيب') }}</th><th>{{ t('التشخيص') }}</th><th>{{ t('الأدوية') }}</th><th></th></tr></thead><tbody>
  @foreach($prescriptions as $x)<tr>
    <td><a class="cell-user" href="{{ route('patients.show', $x->patient_id) }}"><span class="avatar sm">{{ mb_substr($x->patient->name,0,1) }}</span><span><b>{{ $x->patient->name }}</b><small>{{ $x->patient->code }}</small></span></a></td>
    <td>{{ fdate($x->date) }}</td><td>{{ $x->doctor?->name ?? '—' }}</td><td>{{ \Illuminate\Support\Str::limit($x->diagnosis, 40) ?: '—' }}</td><td><span class="pill">{{ $x->items_count }} {{ t('دواء') }}</span></td>
    <td><div class="btn-row"><a class="btn ico" href="{{ route('prescriptions.show', $x) }}" title="{{ t('عرض وطباعة') }}"><i class="bi bi-printer"></i></a><a class="btn ico" href="{{ route('prescriptions.edit', $x) }}"><i class="bi bi-pencil"></i></a>
      <form method="POST" action="{{ route('prescriptions.destroy', $x) }}" data-confirm="{{ t('حذف الوصفة؟') }}">@csrf @method('DELETE')<button class="btn ico danger"><i class="bi bi-trash"></i></button></form></div></td></tr>@endforeach
  </tbody></table></div>{{ $prescriptions->links() }}@endif
</div>
@endsection
