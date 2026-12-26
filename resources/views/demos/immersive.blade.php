@extends('site.base')
@section('title', $clinic['name'])
@php($img = 'https://images.unsplash.com/photo-'.$s['image'].'?w=1400&q=75&auto=format')
@php($tel = $clinic['phone'] ? 'tel:'.$clinic['phone'] : '#contact')
@push('css')
<style>:root{--dark:{{ $s['dark'] }};--accent:{{ $s['accent'] }}}
.hero{min-height:90vh;color:#fff;display:flex;flex-direction:column;justify-content:space-between}.hero .in{padding-bottom:130px;max-width:none}.hero h1{max-width:700px}
.tiles{margin-top:-80px;position:relative}.tile{background:#fff;padding:28px;border-radius:20px;box-shadow:0 18px 40px #0002;border-bottom:6px solid var(--accent)}
</style>
@endpush
@section('body')
<header class="hero photo" style="background-image:linear-gradient(#0006,#000b),url('{{ $img }}'),linear-gradient(135deg,var(--dark),var(--accent))">
<nav class="wrap"><strong style="font-size:1.4rem">{{ $clinic['name'] }}</strong><a class="btn" href="{{ $tel }}">اتصل بنا</a></nav>
<div class="wrap in"><h1>{{ $s['headline'] }}</h1><p style="margin:14px 0 22px">عيادة {{ $s['name'] }} بمواعيد منظمة واهتمام بكل تفصيلة.</p><a class="btn" href="{{ $tel }}">احجز موعدك</a></div></header>
<div class="wrap grid tiles">@foreach($s['services'] as $x)<div class="tile"><h3 style="color:var(--dark)">{{ $x }}</h3><p>استشارة وخطة مناسبة لحالتك.</p></div>@endforeach</div>
<section class="wrap" style="text-align:center"><h2>زيارتك الأولى</h2><p>هات تقاريرك وأدويتك الحالية، وإحنا هنسمعك قبل أي قرار.</p></section>

<footer id="contact" style="background:var(--dark);color:#fff;padding:40px 0"><div class="wrap"><h2>احجز موعدك</h2>
<p>{{ $clinic['phone'] ?: 'رقم الهاتف' }}</p><p>{{ $clinic['address'] ?: 'عنوان العيادة' }}</p></div></footer>
@include('site.widgets')
@endsection
