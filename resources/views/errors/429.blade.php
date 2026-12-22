@extends('errors.layout')

@section('title', 'Too Many Requests')
@section('code', '429')
@section('eyebrow', 'Too Many Requests')
@section('heading', 'Please Pause for a Moment.')

@php
    $retryAfter = (isset($exception) && method_exists($exception, 'getHeaders'))
        ? ($exception->getHeaders()['Retry-After'] ?? null)
        : null;
@endphp

@section('message')
    Too many attempts were made in a short time.
    @if ($retryAfter)
        Please wait about {{ $retryAfter }} seconds before trying again.
    @else
        Please wait a minute before trying again.
    @endif
@endsection

@section('actions')
    <button class="vv-btn solid" type="button" onclick="if (history.length > 1) { history.back(); } else { window.location.href = '{{ url('/') }}'; }">Go Back</button>
    <a class="vv-btn" href="{{ url('/') }}">Go to Home &rarr;</a>
@endsection
