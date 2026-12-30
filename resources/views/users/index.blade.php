@extends('layouts.app')
@section('title', t('المستخدمون'))
@section('content')
<div class="page-head"><div><h1>{{ t('المستخدمون والصلاحيات') }}</h1><p class="muted">{{ t('مدير النظام، الأطباء، وموظفو الاستقبال') }}</p></div><a class="btn primary" href="{{ route('users.create') }}"><i class="bi bi-person-plus-fill"></i> {{ t('مستخدم جديد') }}</a></div>
<div class="card"><div class="table-wrap"><table><thead><tr><th>{{ t('المستخدم') }}</th><th>{{ t('البريد') }}</th><th>{{ t('الهاتف') }}</th><th>{{ t('الدور') }}</th><th></th></tr></thead><tbody>
@foreach($users as $u)<tr><td><div class="cell-user"><span class="avatar sm">{{ $u->initial }}</span><b>{{ $u->name }}</b></div></td><td><span class="ltr">{{ $u->email }}</span></td><td><span class="ltr">{{ $u->phone ?: '—' }}</span></td>
  <td><span class="badge {{ $u->role==='admin' ? 'b-danger' : ($u->role==='doctor' ? 'b-primary' : 'b-info') }}">{{ t(config('clinic.roles.'.$u->role)) }}</span></td>
  <td><div class="btn-row"><a class="btn ico" href="{{ route('users.edit', $u) }}"><i class="bi bi-pencil"></i></a>@if($u->id !== auth()->id())<form method="POST" action="{{ route('users.destroy', $u) }}" data-confirm="{{ t('حذف المستخدم؟') }}">@csrf @method('DELETE')<button class="btn ico danger"><i class="bi bi-trash"></i></button></form>@endif</div></td></tr>@endforeach
</tbody></table></div></div>
@endsection
