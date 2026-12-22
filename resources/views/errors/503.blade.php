@extends('errors.layout')

@section('title', 'Service Unavailable')
@section('code', '503')
@section('eyebrow', 'Scheduled Maintenance')
@section('heading', 'We Will Be Right Back.')
@section('message', 'Veda Vastu Design Studio is undergoing brief maintenance. Please check back in a few moments.')

@section('actions')
    <button class="vv-btn solid" type="button" onclick="window.location.reload();">Try Again</button>
@endsection
