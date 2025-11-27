@extends('layouts.app')

@section('title', 'B-1/B-2 Tourist & Business Visa - Visit USA | EB Filing Experts')
@section('keywords', 'B-1 visa, B-2 visa, tourist visa, business visa, visit USA, travel to America, DS-160')
@section('description', 'Expert B-1/B-2 visa guidance. Business meetings, tourism, medical treatment, family visits. Temporary visitor visa for up to 6 months. Complete application support.')

@section('content')

@include('partials.b1-b2.hero')
@include('partials.b1-b2.overview')
@include('partials.b1-b2.b1-vs-b2')
@include('partials.b1-b2.eligibility')
@include('partials.b1-b2.process')
@include('partials.b1-b2.documents')
@include('partials.b1-b2.faq')
@include('partials.b1-b2.cta')
@include('partials.b1-b2.related-visas')

@endsection
