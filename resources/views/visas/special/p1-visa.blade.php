@extends('layouts.app')

@section('title', 'P-1 Visa - Athletes & Entertainment Groups | EB Filing Experts')
@section('keywords', 'P-1 visa, P-1A athlete visa, P-1B entertainment visa, sports visa, performer visa, international athlete, entertainment group visa')
@section('description', 'Expert P-1 visa guidance for internationally recognized athletes and entertainment groups. Work authorization for sporting events, competitions, and performances in the United States.')

@section('content')

@include('partials.p1.hero')
@include('partials.p1.overview')
@include('partials.p1.categories')
@include('partials.p1.eligibility')
@include('partials.p1.process')
@include('partials.p1.documents')
@include('partials.p1.faq')
@include('partials.p1.cta')
@include('partials.p1.related-visas')

@endsection
