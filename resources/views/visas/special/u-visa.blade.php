@extends('layouts.app')

@section('title', 'U Visa - Crime Victims | EB Filing Experts')
@section('keywords', 'U visa, crime victim visa, U nonimmigrant status, law enforcement certification, I-918, domestic violence visa, human trafficking victim, path to green card')
@section('description', 'Expert U visa guidance for victims of qualifying crimes. Legal assistance for crime victims seeking U nonimmigrant status with path to permanent residency.')

@section('content')

@include('partials.u.hero')
@include('partials.u.overview')
@include('partials.u.qualifying-crimes')
@include('partials.u.eligibility')
@include('partials.u.process')
@include('partials.u.documents')
@include('partials.u.faq')
@include('partials.u.cta')
@include('partials.u.related-visas')

@endsection
