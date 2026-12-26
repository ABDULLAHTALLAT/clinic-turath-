@extends('site.base')
@section('title', $clinic['name'])
@php($img = 'https://images.unsplash.com/photo-'.$s['image'].'?w=1400&q=75&auto=format')
@php($tel = $clinic['phone'] ? 'tel:'.$clinic['phone'] : '#contact')
@push('css')
<style>:root{--dark:{{ $s['dark'] }};--accent:{{ $s['accent'] }}}
body{background:#f7f9fb}h1,h2{font-family:Amiri,serif;color:var(--dark)}.center{text-align:center;padding:40px 0}
.arch{width:min(620px,100%);height:460px;margin:36px auto 0;border-radius:400px 400px 0 0;border:8px solid #fff;outline:2px solid var(--accent)}
.list{columns:2 260px;column-gap:60px}.list p{break-inside:avoid;border-top:2px solid var(--dark);padding:18px 0 34px;font:700 1.7rem Amiri,serif}
</style>
@endpush
@section('body')
<nav class="wrap" style="justify-content:center;border-bottom:1px solid #d5dde6"><strong style="font:700 2rem Amiri,serif">{{ $clinic['name'] }}</strong></nav>
<div class="wrap center"><h1>{{ $s['headline'] }}</h1><p style="margin:12px 0 22px">طب {{ $s['name'] }} بهدوء وعناية.</p><a class="btn" href="{{ $tel }}">احجز استشارة</a>
<div class="arch photo" style="background-image:url('{{ $img }}'),linear-gradient(160deg,var(--dark),var(--accent))"></div></div>
<section class="wrap"><h2>ما نقدمه</h2><div class="list">@foreach($s['services'] as $x)<p>{{ $x }}</p>@endforeach</div></section>

<footer id="contact" style="background:var(--dark);color:#fff;padding:40px 0"><div class="wrap"><h2>احجز موعدك</h2>
<p>{{ $clinic['phone'] ?: 'رقم الهاتف' }}</p><p>{{ $clinic['address'] ?: 'عنوان العيادة' }}</p></div></footer>
@include('site.widgets')
@endsection
