@extends('layouts.app')
@section('title', 'المرضى')
@section('content')
<div class="page-head"><div><h1>المرضى</h1><p class="muted">إدارة ملفات المرضى والبحث فيها</p></div>
  <div class="actions"><a class="btn" href="{{ route('patients.export') }}"><i class="bi bi-file-earmark-spreadsheet"></i> تصدير Excel</a><a class="btn primary" href="{{ route('patients.create') }}"><i class="bi bi-person-plus-fill"></i> مريض جديد</a></div></div>
<div class="card">
  <form class="toolbar" method="GET">
    <input class="input" style="min-width:260px" name="q" value="{{ request('q') }}" placeholder="بحث بالاسم أو الهاتف أو الكود">
    <select name="gender" onchange="this.form.submit()"><option value="">كل الأنواع</option><option value="male" @selected(request('gender')==='male')>ذكر</option><option value="female" @selected(request('gender')==='female')>أنثى</option></select>
    <button class="btn"><i class="bi bi-search"></i> بحث</button>
  </form>
  @if($patients->isEmpty())<div class="empty"><i class="bi bi-people"></i>لا يوجد مرضى مطابقين</div>@else
  <div class="table-wrap"><table>
    <thead><tr><th>المريض</th><th>الهاتف</th><th>العمر</th><th>فصيلة الدم</th><th>آخر زيارة</th><th></th></tr></thead>
    <tbody>@foreach($patients as $p)
      <tr>
        <td><a class="cell-user" href="{{ route('patients.show', $p) }}"><span class="avatar" style="background:{{ $p->color }}">{{ $p->initial }}</span><span><b>{{ $p->name }}</b><small>{{ $p->code }} • {{ $p->gender==='male' ? 'ذكر' : 'أنثى' }}</small></span></a></td>
        <td><span class="ltr">{{ $p->phone ?: '—' }}</span></td><td>{{ $p->age ? $p->age.' سنة' : '—' }}</td>
        <td>@if($p->blood_type)<span class="pill">{{ $p->blood_type }}</span>@else — @endif</td><td>{{ fdate($p->last_visit) }}</td>
        <td><div class="btn-row">
          <a class="btn ico" href="{{ route('patients.show', $p) }}" title="عرض"><i class="bi bi-eye"></i></a>
          <a class="btn ico" href="{{ route('patients.edit', $p) }}" title="تعديل"><i class="bi bi-pencil"></i></a>
          @if(auth()->user()->hasRole('admin'))<form method="POST" action="{{ route('patients.destroy', $p) }}" data-confirm="أرشفة المريض؟ سجلاته وفواتيره تظل محفوظة.">@csrf @method('DELETE')<button class="btn ico danger" title="حذف"><i class="bi bi-trash"></i></button></form>@endif
        </div></td>
      </tr>@endforeach</tbody></table></div>
  {{ $patients->links() }}@endif
</div>
@endsection
