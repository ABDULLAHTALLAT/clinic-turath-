@extends('company.layout')
@section('title', tx('من نحن', 'About'))
@section('body')
<section class="wrap two"><div><h1>{{ tx('من نحن', 'About us') }}</h1><p>{{ tx('تراث ميد تبني أدوات رقمية للعيادات: نظام إدارة ومواقع حجز بالعربية والإنجليزية.', 'Turath Med builds digital tools for clinics: management software and booking websites in Arabic and English.') }}</p></div>@include('company.svg.hero')</section>
@endsection
