@extends('layouts.app')

@section('title', 'H1B Visa - Specialty Occupation Work Visa | EB Filing Experts')
@section('keywords', 'H1B visa, H1B lottery, specialty occupation visa, work visa USA')
@section('description', 'Expert guidance for H1B visa applications. Navigate the H1B lottery and application process with our proven strategies for tech professionals.')

@section('content')

@include('partials.h1b.hero')
@include('partials.h1b.overview')
@include('partials.h1b.requirements')
@include('partials.h1b.lottery-process')
@include('partials.h1b.benefits')
@include('partials.h1b.timeline')
@include('partials.h1b.alternatives')
@include('partials.h1b.cta')
@include('partials.testimonials')

@endsection
