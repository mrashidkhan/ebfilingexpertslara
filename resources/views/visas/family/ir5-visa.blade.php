@extends('layouts.app')

@section('title', 'IR-5 Parent Visa - Bring Your Parents to USA | EB Filing Experts')
@section('keywords', 'IR-5 visa, parent visa, green card for parents, sponsor parents, I-130 parents, bring parents to USA')
@section('description', 'Expert IR-5 parent visa guidance. U.S. citizens 21+ can bring parents as immediate relatives. No quota, no waiting. Direct green card. Complete process support.')

@section('content')

@include('partials.ir5.hero')
@include('partials.ir5.overview')
@include('partials.ir5.eligibility')
@include('partials.ir5.process')
@include('partials.ir5.documents')
@include('partials.ir5.financial-support')
@include('partials.ir5.faq')
@include('partials.ir5.cta')
@include('partials.ir5.related-visas')

@endsection
