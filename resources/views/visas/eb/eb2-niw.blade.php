@extends('layouts.app')

@section('title', 'EB2-NIW Green Card - National Interest Waiver | EB Filing Experts')
@section('keywords', 'EB2-NIW visa, National Interest Waiver, EB2 green card, NIW application')
@section('description', 'Expert guidance for EB2-NIW green card applications. Bypass labor certification with National Interest Waiver for exceptional professionals.')

@section('content')

@include('partials.eb2niw.hero')
@include('partials.eb2niw.overview')
@include('partials.eb2niw.criteria')
@include('partials.eb2niw.services')
@include('partials.eb2niw.cta')
{{-- @include('partials.testimonials') --}}

@endsection
