@extends('frontend.layouts.auth')

@section('title', 'Login')

@section('content')
<div class="as_auth_page">

    <!-- Left: slider -->
    <aside class="as_auth_visual" aria-label="Strategic Astro Vastu highlights">
        @php
            $slides = [
                ['title' => 'Clarity for the decisions that matter', 'text' => 'Astrology and Vastu guidance, tailored to your chart and your space.'],
                ['title' => 'Your consultations, all in one place', 'text' => 'Review sessions, reports and recommendations whenever you need them.'],
                ['title' => 'Plan ahead with confidence', 'text' => 'Pick the right timing for the big moments in business and family life.'],
            ];
        @endphp

        @foreach ($slides as $i => $slide)
            <div class="as_auth_slide {{ $i === 0 ? 'is-active' : '' }}" data-slide>
                <img src="{{ custom_asset('assets/images/login_slide1.png') }}" alt="Strategic Astrology">
            </div>
        @endforeach

        <div class="as_auth_caption">
            <h2 id="as_caption_title">{{ $slides[0]['title'] }}</h2>
            <p id="as_caption_text">{{ $slides[0]['text'] }}</p>
            <div class="as_auth_dots" role="tablist" aria-label="Slides">
                @foreach ($slides as $i => $slide)
                    <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" data-dot="{{ $i }}" aria-label="Show slide {{ $i + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </aside>

    <!-- Right: form -->
    <main class="as_auth_panel">
        <div class="as_auth_card">
            <a href="{{ route('home') }}" class="as_auth_logo">
                <img src="{{ custom_asset('assets/images/strategic-astro-vastu-logo.svg') }}" alt="Strategic Astro Vastu">
            </a>

            <h1>Welcome back!</h1>
            <p class="as_auth_sub">Log in to access your account.</p>

            @if (session('status'))
                <div class="as_demo_note is-visible" style="background:#eaf7ee;color:#1f6b3a;margin:0 0 18px;">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Google login -->
            <a href="{{ route('auth.google') }}" class="as_btn_google">
                <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span>Continue with Google</span>
            </a>

            <div class="as_auth_or">or sign in with email</div>

            <form action="{{ route('login.submit') }}" method="POST" id="as_login_form" novalidate>
                @csrf

                <div class="as_field">
                    <label for="as_email">Email address</label>
                    <div class="as_input_wrap">
                        <svg class="as_icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <polyline points="3 7 12 13 21 7"></polyline>
                        </svg>
                        <input type="email" id="as_email" name="email" placeholder="you@example.com"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" autocomplete="email" required autofocus>
                    </div>
                    @error('email')
                        <small class="as_error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="as_field">
                    <label for="as_password">Password</label>
                    <div class="as_input_wrap">
                        <svg class="as_icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="11" width="16" height="10" rx="2"></rect>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                        </svg>
                        <input type="password" id="as_password" name="password" placeholder="Enter your password"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="current-password" required>
                        <button type="button" class="as_pw_toggle" id="as_pw_toggle" aria-label="Show password">
                            <svg id="as_eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <small class="as_error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="as_login_data">
                    <label>
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                </div>

                <div class="as_recaptcha">
                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                </div>
                @error('g-recaptcha-response')
                    <small class="as_error text-center" style="text-align:center;margin:-8px 0 16px;">{{ $message }}</small>
                @enderror

                <button type="submit" class="as_btn_submit" id="as_submit">
                    <span>Sign in</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <p class="as_auth_switch">
                Don't have an account? <a href="{{ route('register.show') }}">Register now</a>
            </p>
        </div>
    </main>
</div>

<script>
(function () {
    // ----- Slider (fade + dots) -----
    var slides = document.querySelectorAll('[data-slide]');
    var dots = document.querySelectorAll('[data-dot]');
    var titleEl = document.getElementById('as_caption_title');
    var textEl = document.getElementById('as_caption_text');
    var captions = @json($slides);
    var current = 0, timer;

    function show(i) {
        current = i;
        slides.forEach(function (s, n) { s.classList.toggle('is-active', n === i); });
        dots.forEach(function (d, n) { d.classList.toggle('is-active', n === i); });
        if (titleEl && captions[i]) {
            titleEl.textContent = captions[i].title;
            textEl.textContent = captions[i].text;
        }
    }
    function start() {
        if (slides.length < 2) return;
        timer = setInterval(function () { show((current + 1) % slides.length); }, 5000);
    }
    dots.forEach(function (d) {
        d.addEventListener('click', function () {
            clearInterval(timer);
            show(parseInt(d.getAttribute('data-dot'), 10));
            start();
        });
    });
    start();

    // ----- Show / hide password -----
    var pw = document.getElementById('as_password');
    var toggle = document.getElementById('as_pw_toggle');
    toggle.addEventListener('click', function () {
        var hidden = pw.type === 'password';
        pw.type = hidden ? 'text' : 'password';
        toggle.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
    });

    // ----- Prevent double submit -----
    var form = document.getElementById('as_login_form');
    var submitBtn = document.getElementById('as_submit');
    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.querySelector('span').textContent = 'Signing in...';
    });
})();
</script>
@endsection