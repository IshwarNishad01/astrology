@extends('errors.layout')

@section('title', 'Session Expired')
@section('code', '419')
@section('eyebrow', 'Session Expired')
@section('heading', 'Your Session Has Timed Out.')
@section('message', 'For your security, this form expired due to inactivity. Please go back, refresh the page, and submit again.')

@section('actions')
    <button class="vv-btn solid" type="button" onclick="if (history.length > 1) { history.back(); } else { window.location.reload(); }">Go Back &amp; Retry</button>
    <a class="vv-btn" href="{{ url('/') }}">Go to Home &rarr;</a>
@endsection
