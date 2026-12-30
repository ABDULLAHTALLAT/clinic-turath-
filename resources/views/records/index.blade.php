@extends('layouts.app')
@section('title', t('التقارير الطبية'))
@section('content')
<div class="page-head"><div><h1>{{ t('التقارير الطبية') }}</h1><p class="muted">{{ t('سجل الزيارات والتشخيصات والعلامات الحيوية') }}</p></div><a class="btn primary" href="{{ route('records.create') }}"><i class="bi bi-clipboard2-plus"></i> {{ t('تقرير جديد') }}</a></div>
<div class="card">
  <form class="toolbar" method="GET"><input class="input" name="q" value="{{ request('q') }}" placeholder="{{ t('اسم المريض أو التشخيص') }}" style="min-width:260px"><button class="btn"><i class="bi bi-search"></i> {{ t('بحث') }}</button></form>
  @if($records->isEmpty())<div class="empty"><i class="bi bi-clipboard2"></i>{{ t('لا توجد تقارير') }}</div>@else
  <div class="table-wrap"><table><thead><tr><th>{{ t('المريض') }}</th><th>{{ t('التاريخ') }}</th><th>{{ t('التشخيص') }}</th><th>{{ t('الطبيب') }}</th><th>{{ t('الزيارة القادمة') }}</th><th></th></tr></thead><tbody>
  @foreach($records as $r)<tr>
    <td><a class="cell-user" href="{{ route('patients.show', $r->patient_id) }}"><span class="avatar sm">{{ mb_substr($r->patient->name,0,1) }}</span><b>{{ $r->patient->name }}</b></a></td>
    <td>{{ fdate($r->visit_date) }}</td><td>{{ \Illuminate\Support\Str::limit($r->diagnosis, 45) ?: '—' }}</td><td>{{ $r->doctor?->name ?? '—' }}</td><td>{{ fdate($r->next_visit) }}</td>
    <td><div class="btn-row"><a class="btn ico" href="{{ route('records.show', $r) }}"><i class="bi bi-eye"></i></a><a class="btn ico" href="{{ route('records.edit', $r) }}"><i class="bi bi-pencil"></i></a>
      <form method="POST" action="{{ route('records.destroy', $r) }}" data-confirm="{{ t('حذف التقرير؟') }}">@csrf @method('DELETE')<button class="btn ico danger"><i class="bi bi-trash"></i></button></form></div></td></tr>@endforeach
  </tbody></table></div>{{ $records->links() }}@endif
</div>
@endsection
