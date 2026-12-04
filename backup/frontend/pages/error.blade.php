@extends('frontend.layouts.app')

@section('title', 'ERROR 404')

@section('content')
<section class="as_error_wrapper as_reveal">
    <div class="as_error_detail_box text-center">
        <img src="{{ asset('public/assets/images/404_circle.png') }}" alt="" class="as_circle">

        <img src="{{ asset('public/assets/images/error.png') }}" alt="" class="img-responsive">
        <p>Oops... Page Not Found</p>
        <div class="as_padderBottom40">Do not Worry. Back To Previous Pages</div>
        <a href="{{ route('home') }}" class="as_btn">back to home</a>
    </div>
</section>
@endsection