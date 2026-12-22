@extends('errors.layout')

@section('title', 'Page Not Found')
@section('code', '404')
@section('eyebrow', 'Page Not Found')
@section('heading', 'This Space Seems Uncharted.')
@section('message', 'The page you are looking for may have been moved, renamed, or is temporarily unavailable.')

@section('actions')
    <a class="vv-btn solid" href="{{ url('/') }}">Go to Home &rarr;</a>
    <a class="vv-btn tan" href="{{ url('/veda-score') }}">Check Veda Score FREE</a>
    <a class="vv-btn" href="{{ url('/appointment') }}">Book a Private Consultation</a>
@endsection
