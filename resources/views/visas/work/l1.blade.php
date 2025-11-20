@extends('layouts.app')

@section('title', 'L1 Visa - Intracompany Transfer | EB Filing Experts')
@section('keywords', 'L1 visa, L1A visa, L1B visa, intracompany transfer, multinational transfer')
@section('description', 'Expert guidance for L1 visa applications. Transfer executives, managers, and specialized knowledge employees to your U.S. office with no annual cap.')

@section('content')

@include('partials.l1.hero')
@include('partials.l1.stats')
@include('partials.l1.overview')
@include('partials.l1.classifications')
@include('partials.l1.requirements')
@include('partials.l1.benefits')
@include('partials.l1.dependents')
@include('partials.l1.process')
@include('partials.l1.blanket')
@include('partials.l1.cta')
@include('partials.testimonials')

@endsection
