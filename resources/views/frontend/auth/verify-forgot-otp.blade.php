@extends('frontend.layouts.app')

@section('content')
    <section class="main-banner" style="background-image: url('{{ asset('frontend/assets/img/bg/course-bg.jpg') }}');">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 text-center z-1 position-relative wow fadeInUp">
                    <h2>Verify OTP</h2>
                    <p>
                        <a href="{{ route('home') }}">Home</a> <i class='bx bx-chevrons-right'></i> Verify OTP
                    </p>
                </div>
            </div>
        </div>
        <img src="{{ asset('frontend/assets/img/shapes/hsmile.svg') }}" alt="img" class="blshape">
        <img src="{{ asset('frontend/assets/img/shapes/hstart.svg') }}" alt="img" class="brshape">
        <div class="bbig_shape"></div>
    </section>

    <section class="login_register section-padding">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 mx-auto wow fadeIn">
                    <div class="login">
                        <h4 class="login_register_title">Verify OTP</h4>
                        <p class="text-muted mb-4">Please enter the 6-digit OTP sent to your email <strong>{{ session('password_reset_email') }}</strong>.</p>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('password.verify-otp.submit') }}" method="POST">
                            @csrf

                            <div class="form-group mb-4">
                                <label for="otp">Enter 6-Digit OTP<span>*</span></label>
                                <input type="text" id="otp" placeholder="Enter OTP"
                                    class="form-control" name="otp" maxlength="6" required autofocus>
                            </div>

                            <div class="form-group col-lg-12">
                                <button class="bg-btn" type="submit">Verify OTP <i
                                        class="fa-solid fa-arrow-right"></i></button>
                            </div>
                        </form>

                        <p class="mt-3">
                            Did not receive OTP? 
                            <form action="{{ route('password.send-otp') }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="email" value="{{ session('password_reset_email') }}">
                                <button type="submit" class="btn btn-link p-0 m-0 align-baseline text-warning fw-bold">Resend OTP</button>
                            </form>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
