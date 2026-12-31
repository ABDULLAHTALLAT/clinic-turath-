@extends('layouts.app')
@section('title', t('رسائل الموقع'))
@section('content')
<div class="page-head"><div><h1>{{ t('رسائل الموقع') }}</h1></div></div>
<div class="card" id="compose" style="margin-bottom:16px">
  @if($selected)
    <div class="card-head" style="justify-content:space-between;flex-wrap:wrap;gap:8px"><h3>{{ t('إرسال إلى') }}: {{ $selected->name }}</h3><span class="muted" dir="ltr">{{ $selected->email }} {{ $selected->phone ? '• '.$selected->phone : '' }}</span></div>
    <form method="post" action="{{ route('inbox.reply', $selected) }}">@csrf
      <div class="field"><label for="subject">{{ t('العنوان') }}</label><input id="subject" name="subject" required value="{{ old('subject', t('رد على رسالتك').': '.$selected->subject) }}" style="width:100%"></div>
      <div class="field"><label for="body">{{ t('الرسالة') }}</label><textarea id="body" name="body" rows="5" required style="width:100%">{{ old('body', t('أهلاً ').$selected->name.t('، شكراً لتواصلك معنا.')) }}</textarea></div>
      <div class="btn-row" style="margin-top:14px">
        <button class="btn primary" name="channel" value="email"><i class="bi bi-envelope-fill"></i> {{ t('أرسل إيميل') }}</button>
        @if($selected->phone)<button class="btn" name="channel" value="whatsapp" formtarget="_blank"><i class="bi bi-whatsapp"></i> {{ t('أرسل واتساب') }}</button>@endif
      </div>
    </form>
  @else
    <p class="muted">{{ t('اختر عميلاً من الجدول لترسل له.') }}</p>
  @endif
</div>
<div class="card">
  @if($items->isEmpty())<div class="empty"><i class="bi bi-envelope"></i>{{ t('لا توجد رسائل بعد') }}</div>@else
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>{{ t('الاسم') }}</th><th>{{ t('الرسالة') }}</th><th>{{ t('الحالة') }}</th><th></th></tr></thead>
    <tbody>@foreach($items as $m)
      <tr @style(['background:var(--soft)' => $selected?->id === $m->id])>
        <td>{{ $items->firstItem() + $loop->index }}</td>
        <td><b>{{ $m->name }}</b><br><small dir="ltr">{{ $m->email }}</small>@if($m->phone)<br><small dir="ltr">{{ $m->phone }}</small>@endif</td>
        <td style="min-width:200px"><b>{{ $m->subject }}</b><br><span style="white-space:pre-line">{{ $m->message }}</span><br><small class="muted" dir="ltr">{{ $m->created_at->format('Y-m-d H:i') }}</small></td>
        <td style="white-space:nowrap">{{ $m->replied_at ? t('تم الرد') : t('جديدة') }}</td>
        <td><a class="btn sm" href="{{ route('inbox', ['to' => $m->id, 'page' => $items->currentPage()]) }}#compose">{{ t('اختيار') }}</a></td>
      </tr>@endforeach</tbody></table></div>
  {{ $items->links() }}@endif
</div>
<form class="card toolbar" method="post" action="{{ route('inbox.email') }}" style="margin-top:16px">@csrf
  <label>{{ t('البريد الذي تصل إليه الفورمات') }}</label>
  <input class="input" name="contact_email" type="email" value="{{ setting('contact_email') }}" required>
  <button class="btn">{{ t('حفظ') }}</button>
</form>
@endsection
