@extends('layouts.app')

@section('title', 'R-1 Visa - Religious Workers | EB Filing Experts')
@section('keywords', 'R-1 visa, religious worker visa, minister visa, religious vocation, religious occupation, nonprofit religious organization, EB-4')
@section('description', 'Expert R-1 visa guidance for religious workers, ministers, and religious vocations. Work authorization for nonprofit religious organizations in the United States.')

@section('content')

@include('partials.r1.hero')
@include('partials.r1.overview')
@include('partials.r1.worker-types')
@include('partials.r1.eligibility')
@include('partials.r1.process')
@include('partials.r1.documents')
@include('partials.r1.faq')
@include('partials.r1.cta')
@include('partials.r1.related-visas')

@endsection
