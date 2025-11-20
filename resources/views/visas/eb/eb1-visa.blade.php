@extends('layouts.app')

@section('title', 'EB1A Green Card - Permanent Residency | EB Filing Experts')
@section('keywords', 'EB1A visa, EB1A green card, extraordinary ability visa, permanent residency')
@section('description', 'Expert guidance for EB1A green card applications. Fast-track your U.S. permanent residency with our proven EB1A visa strategy.')

@section('content')

@include('partials.eb1a.hero')
@include('partials.eb1a.overview')
@include('partials.eb1a.benefits')
@include('partials.eb1a.criteria')
@include('partials.eb1a.why-choose-us')
@include('partials.eb1a.cta')
{{-- @include('partials.testimonials') --}}

@endsection
