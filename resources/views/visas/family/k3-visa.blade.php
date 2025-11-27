@extends('layouts.app')

@section('title', 'K-3 Spouse Visa - Temporary Entry for Married Couples | EB Filing Experts')
@section('keywords', 'K-3 visa, spouse visa, K3 visa, temporary spouse visa, I-129F, married couple visa')
@section('description', 'Expert K-3 spouse visa guidance. Temporary visa for married couples awaiting CR-1/IR-1 approval. Work authorization available. Compare K-3 vs CR-1 options.')

@section('content')

@include('partials.k3.hero')
@include('partials.k3.overview')
@include('partials.k3.eligibility')
@include('partials.k3.process')
@include('partials.k3.documents')
@include('partials.k3.k4-dependent')
@include('partials.k3.faq')
@include('partials.k3.cta')
@include('partials.k3.related-visas')

@endsection
