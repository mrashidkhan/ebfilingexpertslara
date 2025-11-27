@extends('layouts.app')

@section('title', 'About Us - Travisa')

@section('content')

@include('partials.breadcrumb', ['title' => 'About Us'])

@include('partials.about')

@include('partials.detail')

@endsection
