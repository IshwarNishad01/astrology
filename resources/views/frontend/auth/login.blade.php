@extends('frontend.layouts.app')

@section('title', 'Sign In | Veda Vastu Design Studio')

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
            <h2>Welcome back</h2>
            <p>Sign in to continue with Veda Vastu Design Studio.</p>
        </aside>

        <div class="va-main">
            <h1>Sign in</h1>
            <p class="va-sub">Enter your details to access your account.</p>

            @if (session('status')) <div class="va-status">{{ session('status') }}</div> @endif
            @if (session('error')) <small class="va-error">{{ session('error') }}</small> @endif

            @if (Route::has('auth.google'))
                <a href="{{ route('auth.google') }}" class="va-google"><svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg><span>Sign in with Google</span></a>
                <div class="va-or">or sign in with email</div>
            @endif

            <form action="{{ Route::has('login.store') ? route('login.store') : url('/login') }}" method="POST" id="va-login">
                @csrf
                <div class="va-field">
                    <label for="va_email">Email address</label>
                    <input type="email" id="va_email" name="email" placeholder="you@example.com" autocomplete="email" class="@error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                    
                    @error('email') <small class="va-error">{{ $message }}</small> @enderror
                </div>
                <div class="va-field">
                    <label for="va_password">Password</label>
                    <input type="password" id="va_password" name="password" placeholder="Your password" autocomplete="current-password" class="@error('password') is-invalid @enderror" required>
                    @error('password') <small class="va-error">{{ $message }}</small> @enderror
                </div>
                <div class="va-row">
                    <label><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> Remember me</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>
                <div class="va-captcha">
                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                </div>
                @error('g-recaptcha-response')
                    <small class="va-error" style="text-align:center;margin:-8px 0 16px">{{ $message }}</small>
                @enderror

                <button type="submit" class="va-submit">Sign in</button>
            </form>

            <p class="va-switch">New here? <a href="{{ route('register.show') }}">Create an account</a></p>
        </div>
    </div>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
(function () {
    var form = document.getElementById('va-login');
    var submit = form.querySelector('.va-submit');
    form.addEventListener('submit', function () {
        submit.disabled = true;
        submit.textContent = 'Signing in...';
    });
})();
</script>
@endsection
