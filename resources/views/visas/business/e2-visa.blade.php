@extends('layouts.app')

@section('title', 'E-2 Treaty Investor Visa - Start Your U.S. Business | EB Filing Experts')
@section('keywords', 'E-2 visa, treaty investor, invest in USA, E2 business visa, entrepreneur visa, substantial investment')
@section('description', 'Expert E-2 Treaty Investor visa guidance. Start or acquire a U.S. business with $100K-$200K+ investment. No cap, renewable indefinitely, spouse work authorization.')

@section('content')

@include('partials.e2.hero')
@include('partials.e2.overview')
@include('partials.e2.eligibility')
@include('partials.e2.investment')
@include('partials.e2.process')
@include('partials.e2.documents')
@include('partials.e2.spouse-benefits')
@include('partials.e2.faq')
@include('partials.e2.cta')
@include('partials.e2.related-visas')

@endsection
