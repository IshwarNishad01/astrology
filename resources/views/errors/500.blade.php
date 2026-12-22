@extends('errors.layout')

@section('title', 'Server Error')
@section('code', '500')
@section('eyebrow', 'Server Error')
@section('heading', 'Something Went Wrong.')
@section('message', 'We encountered an unexpected issue while loading this page. Please try again shortly or reach out to our team.')

@section('actions')
    <a class="vv-btn solid" href="{{ url('/') }}">Go to Home &rarr;</a>
    <a class="vv-btn" href="{{ url('/contact') }}">Contact Support</a>
@endsection
