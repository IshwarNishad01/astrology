@extends('frontend.layouts.app')

@section('title', 'Verify OTP | Veda Vastu Design Studio')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ custom_asset('assets/css/auth.css') }}?v={{ file_exists(public_path('assets/css/auth.css')) ? filemtime(public_path('assets/css/auth.css')) : time() }}">

<div class="va">
    <div class="va-box">
        <aside class="va-side">
            <svg class="va-art" viewBox="0 0 240 240" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<g class="ring"><circle cx="120" cy="120" r="114"/><circle cx="120" cy="120" r="92"/><path d="M120.0 28.0L120.0 6.0M166.0 40.3L177.0 21.3M199.7 74.0L218.7 63.0M212.0 120.0L234.0 120.0M199.7 166.0L218.7 177.0M166.0 199.7L177.0 218.7M120.0 212.0L120.0 234.0M74.0 199.7L63.0 218.7M40.3 166.0L21.3 177.0M28.0 120.0L6.0 120.0M40.3 74.0L21.3 63.0M74.0 40.3L63.0 21.3" opacity=".6"/><text x="146.7" y="20.5">&#9800;&#xFE0E;</text><text x="192.8" y="47.2">&#9801;&#xFE0E;</text><text x="219.5" y="93.3">&#9802;&#xFE0E;</text><text x="219.5" y="146.7">&#9803;&#xFE0E;</text><text x="192.8" y="192.8">&#9804;&#xFE0E;</text><text x="146.7" y="219.5">&#9805;&#xFE0E;</text><text x="93.3" y="219.5">&#9806;&#xFE0E;</text><text x="47.2" y="192.8">&#9807;&#xFE0E;</text><text x="20.5" y="146.7">&#9808;&#xFE0E;</text><text x="20.5" y="93.3">&#9809;&#xFE0E;</text><text x="47.2" y="47.2">&#9810;&#xFE0E;</text><text x="93.3" y="20.5">&#9811;&#xFE0E;</text></g>
<circle cx="120" cy="120" r="66" stroke-dasharray="2 7" opacity=".6"/>
<text class="dir" x="120" y="41">N</text><text class="dir" x="199" y="120">E</text><text class="dir" x="120" y="199">S</text><text class="dir" x="41" y="120">W</text>
<path class="draw" pathLength="1" stroke-width="2" d="M76 118L120 80L164 118M85 111V160H155V111"/>
<path class="draw d2" pathLength="1" stroke-width="1.3" d="M85 133H112M126 133H155M104 133V111"/>
<path class="draw d3" pathLength="1" stroke-width="1.3" d="M113 160v-14a7 7 0 0 1 14 0v14M92 143h13v10H92zM135 143h13v10h-13z"/>
<path fill="#d6bd8e" stroke="none" d="M139 69a9 9 0 1 0 8 13 7.5 7.5 0 0 1-8-13z"/>
<path class="star" d="M98 74l2 5 5 2-5 2-2 5-2-5-5-2 5-2z"/>
<path class="star" style="animation-delay:1.2s" d="M120 62l1.5 3.5 3.5 1.5-3.5 1.5-1.5 3.5-1.5-3.5-3.5-1.5 3.5-1.5z"/>
<circle class="star" style="animation-delay:.6s" cx="165" cy="97" r="2"/>
</svg>
            <h2>Check your inbox</h2>
            <p>We sent a 6-digit code to your email. Enter it to finish setting up your account.</p>
        </aside>

        <div class="va-main">
            <h1>Verify your email</h1>
            <p class="va-sub">
                Enter the 6-digit code sent to
                <strong>{{ $user->email }}</strong>
            </p>

            @if (session('status') || session('success'))
                <div class="va-status">{{ session('status') ?? session('success') }}</div>
            @endif
            @if (session('error'))
                <small class="va-error">{{ session('error') }}</small>
            @endif

            <form action="{{ route('verification.verify') }}" method="POST" id="va-otp">
                @csrf
                <div class="va-field">
                    <label for="va_otp_input">6-digit one-time code</label>
                    <input type="text" id="va_otp_input" name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="••••••" autocomplete="one-time-code" class="@error('otp') is-invalid @enderror" value="{{ old('otp') }}" required autofocus style="letter-spacing:0.35em;font-weight:700;text-align:center;">
                    @error('otp') <small class="va-error">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="va-submit">Verify &amp; proceed</button>
            </form>

            <form action="{{ route('verification.resend') }}" method="POST" id="va-resend" style="margin-top:14px;">
                @csrf
                <p class="va-switch">
                    Didn't receive the code?
                    <button type="submit" id="va-resend-btn" style="background:none;border:none;padding:0;color:inherit;font:inherit;font-weight:700;text-decoration:underline;cursor:pointer;">Resend OTP</button>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var form = document.getElementById('va-otp');
    var submit = form.querySelector('.va-submit');
    form.addEventListener('submit', function () {
        submit.disabled = true;
        submit.textContent = 'Verifying...';
    });

    var resendForm = document.getElementById('va-resend');
    var resendBtn = document.getElementById('va-resend-btn');
    if (resendForm && resendBtn) {
        resendForm.addEventListener('submit', function () {
            resendBtn.disabled = true;
            resendBtn.textContent = 'Sending...';
        });
    }
})();
</script>
@endsection
