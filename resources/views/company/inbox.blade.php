@extends('layouts.app')
@section('title', 'رسائل الموقع')
@section('content')
<h2>رسائل الموقع</h2>
<form method="post" action="{{ route('inbox.email') }}">@csrf
  <label>البريد الذي تصل إليه الفورمات</label>
  <input name="contact_email" type="email" value="{{ setting('contact_email') }}" required>
  <button>حفظ</button>
</form>
@forelse($items as $m)
  <article style="background:var(--card,#fff);padding:16px;border-radius:12px;margin-top:12px">
    <strong>{{ $m->subject }}</strong> — {{ $m->name }} (<a href="mailto:{{ $m->email }}">{{ $m->email }}</a>) {{ $m->phone }}
    <p style="white-space:pre-line">{{ $m->message }}</p><small>{{ $m->created_at->format('Y-m-d H:i') }}</small>
  </article>
@empty
  <p>لا توجد رسائل بعد.</p>
@endforelse
{{ $items->links('pagination::simple-default') }}
@endsection
