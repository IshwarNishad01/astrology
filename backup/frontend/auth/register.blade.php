@extends('frontend.layouts.auth')

@section('title', 'Register')

@section('content')
<div class="as_auth_page">

    <!-- Left: slider -->
    <aside class="as_auth_visual" aria-label="Strategic Astro Vastu highlights">
        @php
            $slides = [
                ['title' => 'Start with a chart made for you', 'text' => 'Create your account to book consultations and keep every report in one place.'],
                ['title' => 'Guidance for home and business', 'text' => 'Get Vastu and astrology recommendations that fit your space and your timing.'],
                ['title' => 'Pick up where you left off', 'text' => 'Your sessions and recommendations are saved to your account.'],
            ];
        @endphp

        @foreach ($slides as $i => $slide)
            <div class="as_auth_slide {{ $i === 0 ? 'is-active' : '' }}" data-slide>
                <img src="{{ asset('public/assets/images/login_slide1.png') }}" alt="Strategic Astrology">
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
                <img src="{{ asset('public/assets/images/strategic-astro-vastu-logo.svg') }}" alt="Strategic Astro Vastu">
            </a>

            <h1>Create account</h1>
            <p class="as_auth_sub">Join Strategic Astro Vastu today.</p>

            <!-- Google sign up -->
            <a href="{{ route('auth.google') }}" class="as_btn_google">
                <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span>Sign up with Google</span>
            </a>

            <div class="as_auth_or">or sign up with email</div>

            <form action="{{ route('register.store') }}" method="POST" id="as_register_form" novalidate>
                @csrf

                <div class="as_field">
                    <label for="as_name">Full name</label>
                    <div class="as_input_wrap">
                        <svg class="as_icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21c0-4 4-7 8-7s8 3 8 7"></path>
                        </svg>
                        <input type="text" id="as_name" name="name" placeholder="Your full name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" autocomplete="name" required autofocus>
                    </div>
                    @error('name')
                        <small class="as_error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="as_field">
                    <label for="as_email">Email address</label>
                    <div class="as_input_wrap">
                        <svg class="as_icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <polyline points="3 7 12 13 21 7"></polyline>
                        </svg>
                        <input type="email" id="as_email" name="email" placeholder="you@example.com"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" autocomplete="email" required>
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
                        <input type="password" id="as_password" name="password" placeholder="At least 6 characters"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="new-password" minlength="6" required>
                        <button type="button" class="as_pw_toggle" data-toggle="as_password" aria-label="Show password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <div class="as_strength" id="as_strength" data-level="0" aria-hidden="true">
                        <span></span><span></span><span></span><span></span>
                    </div>
                    <small class="as_hint" id="as_strength_text">Use 6 or more characters. Add numbers and symbols to make it stronger.</small>
                    @error('password')
                        <small class="as_error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="as_field">
                    <label for="as_password_confirmation">Confirm password</label>
                    <div class="as_input_wrap">
                        <svg class="as_icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"></path>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                        <input type="password" id="as_password_confirmation" name="password_confirmation" placeholder="Re-enter your password"
                            class="form-control" autocomplete="new-password" required>
                        <button type="button" class="as_pw_toggle" data-toggle="as_password_confirmation" aria-label="Show password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <small class="as_hint" id="as_match_text" aria-live="polite"></small>
                </div>

                <div class="as_recaptcha">
                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                </div>
                @error('g-recaptcha-response')
                    <small class="as_error" style="text-align:center;margin:-8px 0 16px;">{{ $message }}</small>
                @enderror

                <button type="submit" class="as_btn_submit" id="as_submit">
                    <span>Create account</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <p class="as_auth_switch">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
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

    // ----- Show / hide password (both fields) -----
    document.querySelectorAll('[data-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-toggle'));
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
        });
    });

    // ----- Password strength + match check -----
    var pw = document.getElementById('as_password');
    var pw2 = document.getElementById('as_password_confirmation');
    var meter = document.getElementById('as_strength');
    var meterText = document.getElementById('as_strength_text');
    var matchText = document.getElementById('as_match_text');
    var labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];

    function score(v) {
        if (!v) return 0;
        var s = 0;
        if (v.length >= 6) s++;
        if (v.length >= 10) s++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
        if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) s++;
        return Math.max(v.length >= 1 ? 1 : 0, s);
    }
    function checkMatch() {
        if (!pw2.value) {
            matchText.textContent = '';
            matchText.className = 'as_hint';
            pw2.classList.remove('is-mismatch');
            return;
        }
        var ok = pw.value === pw2.value;
        matchText.textContent = ok ? 'Passwords match.' : 'Passwords do not match yet.';
        matchText.className = 'as_hint ' + (ok ? 'is-ok' : 'is-bad');
        pw2.classList.toggle('is-mismatch', !ok);
    }
    pw.addEventListener('input', function () {
        var lvl = score(pw.value);
        meter.setAttribute('data-level', lvl);
        meterText.textContent = lvl
            ? 'Password strength: ' + labels[lvl]
            : 'Use 6 or more characters. Add numbers and symbols to make it stronger.';
        checkMatch();
    });
    pw2.addEventListener('input', checkMatch);

    // ----- Prevent double submit (and block obvious mismatch) -----
    var form = document.getElementById('as_register_form');
    var submitBtn = document.getElementById('as_submit');
    form.addEventListener('submit', function (e) {
        if (pw.value !== pw2.value) {
            e.preventDefault();
            checkMatch();
            pw2.focus();
            return;
        }
        submitBtn.disabled = true;
        submitBtn.querySelector('span').textContent = 'Creating account...';
    });
})();
</script>
@endsection