@extends('layouts.app')
@section('title', t('سجل التعديلات'))
@section('content')
@php
  $actions = ['created' => t('إضافة'), 'updated' => t('تعديل'), 'deleted' => t('حذف'), 'viewed' => t('اطلاع')];
  $subjects = ['Patient' => t('مريض'), 'Appointment' => t('موعد'), 'MedicalRecord' => t('تقرير'), 'Prescription' => t('وصفة'), 'Invoice' => t('فاتورة'), 'Doctor' => t('طبيب'), 'InventoryItem' => t('صنف'), 'Setting' => t('الإعدادات'), 'User' => t('مستخدم'), 'PatientFile' => t('ملف')];
@endphp
<div class="page-head"><div><h1>{{ t('سجل التعديلات') }}</h1><p class="muted">{{ t('من عدّل ماذا ومتى') }}</p></div></div>
<div class="card">
  <form class="toolbar" method="GET"><input class="input" name="q" value="{{ request('q') }}" placeholder="{{ t('اسم المستخدم أو السجل') }}"><button class="btn"><i class="bi bi-search"></i> {{ t('بحث') }}</button></form>
  <div class="table-wrap"><table><thead><tr><th>{{ t('الوقت') }}</th><th>{{ t('بواسطة') }}</th><th>{{ t('الإجراء') }}</th><th>{{ t('السجل') }}</th><th>{{ t('الحقول') }}</th><th>IP</th></tr></thead><tbody>
  @forelse($logs as $l)<tr><td><span class="ltr">{{ $l->created_at->format('Y/m/d H:i') }}</span></td><td>{{ $l->user_name ?? t('المريض / الموقع') }}</td><td>{{ $actions[$l->action] ?? $l->action }}</td><td>{{ $subjects[$l->subject] ?? $l->subject }}: {{ $l->label }}</td><td><span class="ltr">{{ $l->fields }}</span></td><td><span class="ltr">{{ $l->ip }}</span></td></tr>
  @empty<tr><td colspan="6">{{ t('لا توجد بيانات') }}</td></tr>@endforelse
  </tbody></table></div>{{ $logs->links() }}
</div>
@endsection
