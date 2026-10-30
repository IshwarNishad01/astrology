@extends('frontend.layouts.app')

@section('content')
    <section class="main-banner" style="background-image: url('{{ asset('frontend/assets/img/bg/course-bg.jpg') }}');">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 text-center z-1 position-relative wow fadeInUp">
                    <h2>Login</h2>
                    <p>
                        <a href="{{ route('home') }}">Home</a> <i class='bx bx-chevrons-right'></i> Login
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
                        <h4 class="login_register_title">Already a Member? Sign In</h4>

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

                        <form action="{{ route('login.submit') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="login-email">Email Address<span>*</span></label>
                                <input type="email" id="login-email" placeholder="Enter Email Address"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- <div class="form-group">
                                <label for="login-password">Password<span>*</span></label>
                                <input type="password" placeholder="Enter Password" id="login-password"
                                    class="form-control @error('password') is-invalid @enderror" name="password">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div> --}}
                            <div class="form-group position-relative">
                                <label for="login-password">Password<span>*</span></label>

                                <input type="password" placeholder="Enter Password" id="login-password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    style="padding-right: 45px;">

                                {{-- <i class="fa-solid fa-eye" id="toggleLoginPassword"
                                    style="position:absolute; right:15px; top:43px; cursor:pointer;"></i> --}}
                                <i class="bi bi-eye" id="toggleLoginPassword"
                                    style="position:absolute; right:15px; top:43px; cursor:pointer;"></i>

                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        
                            <div class="form-group mb-3">
                                <div class="g-recaptcha" data-sitekey="{{config('services.recaptcha.site_key')}}"></div>

                                @error('g-recaptcha-response')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check mb-0">
                                    <input id="rpaword" class="form-check-input" type="checkbox" name="remember">
                                    <label class="form-check-label" for="rpaword">
                                        Remember Me
                                    </label>
                                </div>
                                <a href="{{ route('password.request') }}" class="text-warning small fw-bold">Forgot
                                    Password?</a>
                            </div>

                            <div class="form-group col-lg-12">
                                <button class="bg-btn" type="submit" name="submit">Sign In <i
                                        class="fa-solid fa-arrow-right"></i></button>
                            </div>
                        </form>

                        <p>
                            Don't have an account? <a href="{{ route('register.show') }}">Register Now</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.getElementById('toggleLoginPassword').addEventListener('click', function() {
            const password = document.getElementById('login-password');

            if (password.type === 'password') {
                password.type = 'text';
                this.classList.remove('bi-eye');
                this.classList.add('bi-eye-slash');
            } else {
                password.type = 'password';
                this.classList.remove('bi-eye-slash');
                this.classList.add('bi-eye');
            }
        });
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endsection
