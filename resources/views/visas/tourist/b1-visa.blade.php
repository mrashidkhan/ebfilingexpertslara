@extends('layouts.app')

@section('title', 'B-1 Business Visitor Visa - Temporary Business Travel | EB Filing Experts')
@section('keywords', 'B-1 visa, business visitor visa, US business travel, temporary business visa, DS-160, business meetings USA')
@section('description', 'Expert B-1 business visitor visa guidance. Attend meetings, conferences, negotiate contracts. Temporary business activities for foreign employers. Complete application support.')

@section('content')

@include('partials.b1.hero')
@include('partials.b1.overview')
@include('partials.b1.permissible-activities')
@include('partials.b1.limitations')
@include('partials.b1.process')
@include('partials.b1.documents')
@include('partials.b1.faq')
@include('partials.b1.cta')
@include('partials.b1.related-visas')

@endsection
