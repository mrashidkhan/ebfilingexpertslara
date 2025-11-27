@extends('layouts.app')

@section('title', 'J-1 Exchange Visitor Visa - Cultural & Educational Exchange | EB Filing Experts')
@section('keywords', 'J-1 visa, exchange visitor, DS-2019, SEVIS, 212(e) waiver, academic training, J-2 dependent')
@section('description', 'Expert guidance for J-1 exchange visitor visa applications. Navigate DS-2019, SEVIS, 212(e) home residency requirements, and work authorization with comprehensive support.')

@section('content')

@include('partials.j1.hero')
@include('partials.j1.overview')
@include('partials.j1.categories')
@include('partials.j1.two-year-rule')
@include('partials.j1.process')
@include('partials.j1.dependents')
@include('partials.j1.cta')
@include('partials.j1.related-visas')

@endsection
