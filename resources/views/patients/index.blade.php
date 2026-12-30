@extends('layouts.app')
@section('title', t('المرضى'))
@section('content')
<div class="page-head"><div><h1>{{ t('المرضى') }}</h1><p class="muted">{{ t('إدارة ملفات المرضى والبحث فيها') }}</p></div>
  <div class="actions"><a class="btn" href="{{ route('patients.export') }}"><i class="bi bi-file-earmark-spreadsheet"></i> {{ t('تصدير') }} Excel</a><a class="btn primary" href="{{ route('patients.create') }}"><i class="bi bi-person-plus-fill"></i> {{ t('مريض جديد') }}</a></div></div>
<div class="card">
  <form class="toolbar" method="GET">
    <input class="input" style="min-width:260px" name="q" value="{{ request('q') }}" placeholder="{{ t('بحث بالاسم أو الهاتف أو الكود') }}">
    <select name="gender" onchange="this.form.submit()"><option value="">{{ t('كل الأنواع') }}</option><option value="male" @selected(request('gender')==='male')>{{ t('ذكر') }}</option><option value="female" @selected(request('gender')==='female')>{{ t('أنثى') }}</option></select>
    <button class="btn"><i class="bi bi-search"></i> {{ t('بحث') }}</button>
  </form>
  @if($patients->isEmpty())<div class="empty"><i class="bi bi-people"></i>{{ t('لا يوجد مرضى مطابقين') }}</div>@else
  <div class="table-wrap"><table>
    <thead><tr><th>{{ t('المريض') }}</th><th>{{ t('الهاتف') }}</th><th>{{ t('العمر') }}</th><th>{{ t('فصيلة الدم') }}</th><th>{{ t('آخر زيارة') }}</th><th></th></tr></thead>
    <tbody>@foreach($patients as $p)
      <tr>
        <td><a class="cell-user" href="{{ route('patients.show', $p) }}"><span class="avatar" style="background:{{ $p->color }}">{{ $p->initial }}</span><span><b>{{ $p->name }}</b><small>{{ $p->code }} • {{ $p->gender==='male' ? t('ذكر') : t('أنثى') }}</small></span></a></td>
        <td><span class="ltr">{{ $p->phone ?: '—' }}</span></td><td>{{ $p->age ? $p->age.t(' سنة') : '—' }}</td>
        <td>@if($p->blood_type)<span class="pill">{{ $p->blood_type }}</span>@else — @endif</td><td>{{ fdate($p->last_visit) }}</td>
        <td><div class="btn-row">
          <a class="btn ico" href="{{ route('patients.show', $p) }}" title="{{ t('عرض') }}"><i class="bi bi-eye"></i></a>
          <a class="btn ico" href="{{ route('patients.edit', $p) }}" title="{{ t('تعديل') }}"><i class="bi bi-pencil"></i></a>
          @if(auth()->user()->hasRole('admin'))<form method="POST" action="{{ route('patients.destroy', $p) }}" data-confirm="{{ t('أرشفة المريض؟ سجلاته وفواتيره تظل محفوظة.') }}">@csrf @method('DELETE')<button class="btn ico danger" title="{{ t('حذف') }}"><i class="bi bi-trash"></i></button></form>@endif
        </div></td>
      </tr>@endforeach</tbody></table></div>
  {{ $patients->links() }}@endif
</div>
@endsection
