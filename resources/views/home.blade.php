@extends('layouts.landing')

@section('title', 'Barbar\'s Den - Modern Cuts, Classic Style')

@section('content')
  @include('partials.landing.hero')
  @include('partials.landing.barber')
  @include('partials.landing.services')
  @include('partials.landing.contact')
@endsection
