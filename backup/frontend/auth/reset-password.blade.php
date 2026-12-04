@extends('frontend.layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="as_auth_page">

    <!-- Left: slider -->
    <aside class="as_auth_visual" aria-label="Strategic Astro Vastu highlights">
        @php
            $slides = [
                ['title' => 'One last step', 'text' => 'Choose a new password and you will be back in your account right away.'],
                ['title' => 'Make it a strong one', 'text' => 'Longer passwords with a mix of letters, numbers and symbols are harder to guess.'],
                ['title' => 'Your data stays yours', 'text' => 'Your consultations, reports and recommendations are exactly as you left them.'],
            ];
        @endphp

        @foreach ($slides as $i => $slide)
            <div class="as_auth_slide {{ $i === 0 ? 'is-active' : '' }}" data-slide>
                <img src="{{ asset('public/public/assets/images/login_slide1.png') }}" alt="Strategic Astrology">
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

            <div class="as_auth_icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"></path>
                    <polyline points="9 12 11 14 15 10"></polyline>
                </svg>
            </div>

            <h1>New password</h1>
            <p class="as_auth_sub">Create a secure new password for your account.</p>

            @if (session('status'))
                <div class="as_alert" role="status">{{ session('status') }}</div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" id="as_reset_form" novalidate>
                @csrf

                <div class="as_field">
                    <label for="password">New password</label>
                    <div class="as_input_wrap">
                        <svg class="as_icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="11" width="16" height="10" rx="2"></rect>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                        </svg>
                        <input type="password" id="password" name="password" placeholder="At least 6 characters"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="new-password" minlength="6" required autofocus>
                        <button type="button" class="as_pw_toggle" data-toggle="password" aria-label="Show password">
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
                    <label for="password-confirm">Confirm new password</label>
                    <div class="as_input_wrap">
                        <svg class="as_icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="11" width="16" height="10" rx="2"></rect>
                            <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                        </svg>
                        <input type="password" id="password-confirm" name="password_confirmation" placeholder="Re-enter your new password"
                            class="form-control" autocomplete="new-password" required>
                        <button type="button" class="as_pw_toggle" data-toggle="password-confirm" aria-label="Show password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    <small class="as_hint" id="as_match_text" aria-live="polite"></small>
                </div>

                <button type="submit" class="as_btn_submit" id="as_submit">
                    <span>Update password</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <p class="as_auth_switch">
                Back to <a href="{{ route('login') }}">Sign in</a>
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
    var pw = document.getElementById('password');
    var pw2 = document.getElementById('password-confirm');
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
        return Math.max(1, s);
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
    var form = document.getElementById('as_reset_form');
    var submitBtn = document.getElementById('as_submit');
    form.addEventListener('submit', function (e) {
        if (pw.value !== pw2.value) {
            e.preventDefault();
            checkMatch();
            pw2.focus();
            return;
        }
        submitBtn.disabled = true;
        submitBtn.querySelector('span').textContent = 'Updating...';
    });
})();
</script>
@endsection