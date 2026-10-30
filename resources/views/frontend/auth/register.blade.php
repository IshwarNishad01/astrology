@extends('frontend.layouts.app')

@section('content')
    <section class="main-banner" style="background-image: url('{{ asset('frontend/assets/img/bg/course-bg.jpg') }}');">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 text-center z-1 position-relative wow fadeInUp">
                    <h2>Register</h2>
                    <p>
                        <a href="{{ route('home') }}">Home</a> <i class='bx bx-chevrons-right'></i> Register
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
                    <div class="register">
                        <h4 class="login_register_title">Create a new account</h4>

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

                        <form action="{{ route('register.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="fullname">Full Name <span>*</span></label>
                                <input type="text" id="fullname" name="name"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Enter Full Name"
                                    value="{{ old('name') }}">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address <span>*</span></label>
                                <input type="email" id="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter Email Address" value="{{ old('email') }}">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- <div class="form-group">
                                <label for="password">Password <span>*</span></label>
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter Password">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div> --}}
                            <div class="form-group position-relative">
                                <label for="password">Password <span>*</span></label>

                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter Password" style="padding-right: 45px;">

                                <i class="bi bi-eye position-absolute" id="togglePassword"
                                    style="right: 15px; top: 43px; cursor: pointer;"></i>

                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- <div class="form-group">
                                <label for="password_confirmation">Confirm Password <span>*</span></label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control" placeholder="Confirm Password">
                            </div> --}}
                            <div class="form-group position-relative">
                                <label for="password_confirmation">Confirm Password <span>*</span></label>

                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control" placeholder="Confirm Password" style="padding-right: 45px;">

                                <i class="bi bi-eye position-absolute" id="toggleConfirmPassword"
                                    style="right: 15px; top: 43px; cursor: pointer;"></i>
                            </div>

                            <div class="form-group mb-3">
                                <div class="g-recaptcha" data-sitekey="{{config('services.recaptcha.site_key')}}"></div>

                                @error('g-recaptcha-response')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <button class="bg-btn w-100" type="submit">
                                    Sign Up <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </form>

                        <p>
                            Already have an account?
                            <a href="{{ route('login') }}">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');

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

        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const password = document.getElementById('password_confirmation');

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
