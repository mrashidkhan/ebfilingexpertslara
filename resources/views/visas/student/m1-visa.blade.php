@extends('layouts.app')

@section('title', 'M-1 Vocational Student Visa - Technical & Trade Studies | EB Filing Experts')
@section('keywords', 'M-1 visa, vocational visa, I-20 M-N, SEVP, technical training, practical training PT')
@section('description', 'Expert guidance for M-1 vocational student visa applications. Navigate I-20 M-N, SEVP requirements, and practical training authorization for technical and trade programs.')

@section('content')

@include('partials.m1.hero')
@include('partials.m1.overview')
@include('partials.m1.requirements')
@include('partials.m1.vs-f1')
@include('partials.m1.practical-training')
@include('partials.m1.process')
@include('partials.m1.cta')
@include('partials.m1.related-visas')

@endsection
