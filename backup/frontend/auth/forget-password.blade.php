@extends('frontend.layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="as_auth_page">

    <!-- Left: slider -->
    <aside class="as_auth_visual" aria-label="Strategic Astro Vastu highlights">
        @php
            $slides = [
                ['title' => 'Locked out? It happens', 'text' => 'We will email you a one-time code so you can get back into your account.'],
                ['title' => 'Your readings are safe', 'text' => 'Resetting your password does not change your consultations or reports.'],
                ['title' => 'Back in a minute', 'text' => 'Enter your registered email and follow the steps to set a new password.'],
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
                    <rect x="4" y="11" width="16" height="10" rx="2"></rect>
                    <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                </svg>
            </div>

            <h1>Reset password</h1>
            <p class="as_auth_sub">Enter the email you registered with and we'll send you a one-time code (OTP).</p>

            @if (session('status'))
                <div class="as_alert" role="status">{{ session('status') }}</div>
            @endif

            <form action="{{ route('password.send-otp') }}" method="POST" id="as_forgot_form" novalidate>
                @csrf

                <div class="as_field">
                    <label for="email">Registered email address</label>
                    <div class="as_input_wrap">
                        <svg class="as_icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <polyline points="3 7 12 13 21 7"></polyline>
                        </svg>
                        <input type="email" id="email" name="email" placeholder="you@example.com"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" autocomplete="email" required autofocus>
                    </div>
                    @error('email')
                        <small class="as_error">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="as_btn_submit" id="as_submit">
                    <span>Send OTP</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <p class="as_auth_switch">
                Remember your password? <a href="{{ route('login') }}">Back to sign in</a>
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

    // ----- Prevent double submit -----
    var form = document.getElementById('as_forgot_form');
    var submitBtn = document.getElementById('as_submit');
    form.addEventListener('submit', function () {
        submitBtn.disabled = true;
        submitBtn.querySelector('span').textContent = 'Sending OTP...';
    });
})();
</script>
@endsection