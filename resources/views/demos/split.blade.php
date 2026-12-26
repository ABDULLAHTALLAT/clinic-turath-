@extends('site.base')
@section('title', $clinic['name'])
@php($img = 'https://images.unsplash.com/photo-'.$s['image'].'?w=1400&q=75&auto=format')
@php($tel = $clinic['phone'] ? 'tel:'.$clinic['phone'] : '#contact')
@push('css')
<style>:root{--dark:{{ $s['dark'] }};--accent:{{ $s['accent'] }}}
.hero{display:grid;grid-template-columns:1fr 1fr;min-height:75vh}.hero>div:first-child{padding:8vw 5vw;align-self:center}.hero .photo{border-radius:0 180px 0 0}
.row{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #dde3ea;padding:22px 0;font-size:1.3rem;font-weight:600}.row i{width:36px;height:8px;background:var(--accent);border-radius:8px}
@media(max-width:760px){.hero{grid-template-columns:1fr}.hero .photo{min-height:300px}}
</style>
@endpush
@section('body')
<nav class="wrap"><strong style="font-size:1.4rem">{{ $clinic['name'] }}</strong><a class="btn" href="{{ $tel }}">احجز موعد</a></nav>
<div class="hero"><div><h1 style="color:var(--dark)">{{ $s['headline'] }}</h1><p style="margin:18px 0">عيادة {{ $s['name'] }}: كشف دقيق، خطة علاج واضحة، ومتابعة بعد الزيارة.</p><a class="btn" href="{{ $tel }}">احجز كشفك</a></div><div class="photo" style="background-image:url('{{ $img }}'),linear-gradient(135deg,var(--dark),var(--accent))"></div></div>
<section class="wrap"><h2>خدماتنا</h2>@foreach($s['services'] as $x)<div class="row">{{ $x }}<i></i></div>@endforeach</section>

<footer id="contact" style="background:var(--dark);color:#fff;padding:40px 0"><div class="wrap"><h2>احجز موعدك</h2>
<p>{{ $clinic['phone'] ?: 'رقم الهاتف' }}</p><p>{{ $clinic['address'] ?: 'عنوان العيادة' }}</p></div></footer>
@include('site.widgets')
@endsection
