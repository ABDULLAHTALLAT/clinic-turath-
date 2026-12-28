@extends('company.layout')
@section('title', tx('تواصل معنا', 'Contact'))
@section('body')
<section class="wrap two">
  <div><div style="width:90px">@include('company.svg.mail')</div><h1>{{ tx('تواصل معنا', 'Contact us') }}</h1><p>{{ tx('اكتب رسالتك وسنرد على بريدك.', 'Send a message and we will reply by email.') }}</p></div>
  <form class="form" method="post" action="{{ route('contact.send') }}">@csrf
    <input name="name" value="{{ old('name') }}" placeholder="{{ tx('الاسم', 'Name') }}" required>
    <input name="email" type="email" value="{{ old('email') }}" placeholder="{{ tx('البريد الإلكتروني', 'Email') }}" required>
    <input name="phone" value="{{ old('phone') }}" placeholder="{{ tx('الهاتف', 'Phone') }}">
    <input name="subject" value="{{ old('subject') }}" placeholder="{{ tx('الموضوع', 'Subject') }}" required>
    <textarea name="message" rows="5" placeholder="{{ tx('الرسالة', 'Message') }}" required>{{ old('message') }}</textarea>
    <button class="btn">{{ tx('إرسال', 'Send') }}</button>
  </form>
</section>
@endsection
