@extends('company.layout')
@section('title', tx('الرئيسية', 'Home'))
@section('body')
@include('company.parts.hero')
@include('company.parts.services')
@include('company.parts.cta')
@endsection
