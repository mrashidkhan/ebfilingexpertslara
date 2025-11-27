@extends('layouts.app')

@section('title', 'K-1 Fiancé(e) Visa - Bring Your Partner to USA | EB Filing Experts')
@section('keywords', 'K-1 visa, fiance visa, K1 visa, marry in USA, 90 days marriage, Form I-129F')
@section('description', 'Expert K-1 Fiancé(e) visa guidance. Bring your foreign fiancé(e) to USA to marry within 90 days. Complete I-129F petition support and green card pathway.')

@section('content')

@include('partials.k1.hero')
@include('partials.k1.overview')
@include('partials.k1.eligibility')
@include('partials.k1.process')
@include('partials.k1.documents')
@include('partials.k1.k2-dependent')
@include('partials.k1.faq')
@include('partials.k1.cta')
@include('partials.k1.related-visas')

@endsection
