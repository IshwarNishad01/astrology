@extends('frontend.layouts.auth')

@section('title', 'Verify OTP')

@section('content')
<div class="as_auth_page">

    <!-- Left: slider -->
    <aside class="as_auth_visual" aria-label="Strategic Astro Vastu highlights">
        @php
            $slides = [
                ['title' => 'Welcome to Strategic Astro Vastu', 'text' => 'Confirm your email to finish setting up your account.'],
                ['title' => 'Check your inbox', 'text' => 'We sent a 6-digit code to your email. It can take a minute to arrive.'],
                ['title' => 'Then you are all set', 'text' => 'Book consultations and keep your reports in one place.'],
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
                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                    <polyline points="3 7 12 13 21 7"></polyline>
                </svg>
            </div>

            <h1>Verify your email</h1>
            <p class="as_auth_sub">
                We've sent a 6-digit OTP to<br>
                <strong>{{ $user->email }}</strong>
            </p>

            @if (session('status') || session('success'))
                <div class="as_alert" role="status">{{ session('status') ?? session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="as_alert is-error" role="alert">{{ session('error') }}</div>
            @endif

            <form action="{{ route('verification.verify') }}" method="POST" id="as_otp_form" novalidate>
                @csrf

                {{-- The server still receives one field named "otp" --}}
                <input type="hidden" name="otp" id="otp" value="">

                <span class="as_otp_label" id="as_otp_label">One-time code</span>
                <div class="as_otp_row @error('otp') is-invalid @enderror" id="as_otp_row" role="group" aria-labelledby="as_otp_label">
                    @for ($i = 0; $i < 6; $i++)
                        <input type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="1"
                            autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                            aria-label="Digit {{ $i + 1 }}"
                            data-otp-box
                            {{ $i === 0 ? 'autofocus' : '' }}>
                    @endfor
                </div>
                @error('otp')
                    <small class="as_error">{{ $message }}</small>
                @enderror
                <small class="as_error" id="as_otp_client_error" style="display:none;"></small>

                <button type="submit" class="as_btn_submit" id="as_submit">
                    <span>Verify &amp; proceed</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <div class="as_resend">
                <form action="{{ route('verification.resend') }}" method="POST" id="as_resend_form">
                    @csrf
                    <span>Didn't receive the code?</span>
                    <button type="submit" id="as_resend_btn">Resend OTP</button>
                </form>
            </div>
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

    // ----- OTP boxes -----
    var boxes = Array.prototype.slice.call(document.querySelectorAll('[data-otp-box]'));
    var hidden = document.getElementById('otp');
    var row = document.getElementById('as_otp_row');
    var clientError = document.getElementById('as_otp_client_error');
    var form = document.getElementById('as_otp_form');
    var submitBtn = document.getElementById('as_submit');

    function sync() {
        var code = boxes.map(function (b) { return b.value; }).join('');
        hidden.value = code;
        boxes.forEach(function (b) { b.classList.toggle('is-filled', !!b.value); });
        return code;
    }
    function clearError() {
        clientError.style.display = 'none';
        row.classList.remove('is-invalid');
    }
    function fill(startIndex, digits) {
        var i = startIndex;
        for (var k = 0; k < digits.length && i < boxes.length; k++, i++) {
            boxes[i].value = digits.charAt(k);
        }
        sync();
        boxes[Math.min(i, boxes.length - 1)].focus();
    }

    boxes.forEach(function (box, idx) {
        box.addEventListener('input', function () {
            clearError();
            var digits = box.value.replace(/\D/g, '');
            box.value = '';
            if (digits) fill(idx, digits); else sync();
        });
        box.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && !box.value && idx > 0) {
                boxes[idx - 1].value = '';
                boxes[idx - 1].focus();
                sync();
                e.preventDefault();
            } else if (e.key === 'ArrowLeft' && idx > 0) {
                boxes[idx - 1].focus();
                e.preventDefault();
            } else if (e.key === 'ArrowRight' && idx < boxes.length - 1) {
                boxes[idx + 1].focus();
                e.preventDefault();
            }
        });
        box.addEventListener('paste', function (e) {
            var text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
            if (!text) return;
            e.preventDefault();
            clearError();
            fill(idx, text);
        });
        box.addEventListener('focus', function () { box.select(); });
    });

    // ----- Verify submit -----
    form.addEventListener('submit', function (e) {
        var code = sync();
        if (code.length !== 6) {
            e.preventDefault();
            clientError.textContent = 'Enter all 6 digits of your code.';
            clientError.style.display = 'block';
            row.classList.add('is-invalid');
            var empty = boxes.filter(function (b) { return !b.value; })[0];
            if (empty) empty.focus();
            return;
        }
        submitBtn.disabled = true;
        submitBtn.querySelector('span').textContent = 'Verifying...';
    });

    // ----- Resend submit (prevent double clicks) -----
    var resendForm = document.getElementById('as_resend_form');
    var resendBtn = document.getElementById('as_resend_btn');
    resendForm.addEventListener('submit', function () {
        resendBtn.disabled = true;
        resendBtn.textContent = 'Sending...';
    });
})();
</script>
@endsection