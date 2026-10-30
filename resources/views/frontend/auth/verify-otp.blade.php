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
                        <h4 class="login_register_title">Verify your email</h4>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <p class="mb-3">
                            We sent a 6-digit OTP to <strong>{{ $user->email }}</strong>.
                        </p>

                        <form action="{{ route('verification.verify') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="otp">OTP<span>*</span></label>
                                <input type="text" id="otp" name="otp"
                                    class="form-control text-center @error('otp') is-invalid @enderror"
                                    placeholder="Enter 6 Digit OTP" maxlength="6">
                                @error('otp')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <button class="bg-btn w-100" type="submit">
                                    Verify OTP <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </form>

                        <form action="{{ route('verification.resend') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-link p-0">
                                Resend OTP
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
