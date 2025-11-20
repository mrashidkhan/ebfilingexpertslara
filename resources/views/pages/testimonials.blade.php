@extends('layouts.app')

@section('title', 'Testimonials - Travisa')

@section('content')

@include('partials.breadcrumb', ['title' => 'Testimonials'])

@include('partials.testimonials', [
    'sectionTitle' => 'What Our Clients Say',
    'sectionDescription' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ut amet nemo expedita asperiores commodi accusantium at cum harum, excepturi, quia tempora cupiditate! Adipisci facilis modi quisquam quia distinctio.'
])

@endsection
