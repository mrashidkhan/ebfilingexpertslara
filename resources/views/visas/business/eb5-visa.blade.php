@extends('layouts.app')

@section('title', 'EB-5 Immigrant Investor Visa - Green Card Through Investment | EB Filing Experts')
@section('keywords', 'EB-5 visa, EB5 green card, immigrant investor, regional center, $800K investment, permanent residency')
@section('description', 'Expert EB-5 Immigrant Investor visa guidance. Get U.S. green card through $800K-$1.05M investment. Direct path to permanent residency for entire family.')

@section('content')

@include('partials.eb5.hero')
@include('partials.eb5.overview')
@include('partials.eb5.eligibility')
@include('partials.eb5.investment-options')
@include('partials.eb5.process')
@include('partials.eb5.documents')
@include('partials.eb5.family-benefits')
@include('partials.eb5.faq')
@include('partials.eb5.cta')
@include('partials.eb5.related-visas')

@endsection
