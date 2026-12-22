<div class="top">
    <div class="wrap">
        <span>@if (session('geo.country') && session('geo.country_code') !== 'IN')<span class="in">{{ session('geo.country') }} | </span>@endif<span class="in">India | </span>Global Consultancy (Remote &amp; In-Person)</span>
        <span class="top-links">
            <a class="top-veda" href="{{ route('veda.score') }}">Check Veda Score FREE</a>
            <a href="{{ route('appointment') }}">Book a Private Consultation</a>
        </span>
    </div>
</div>
<header id="site-header">
    <div class="bar">
        <a class="logo" href="{{ route('home') }}">
            <img src="{{ custom_asset('assets/images/veda-vastu-logo-dark.png') }}" alt="Veda Vastu Design Studio" style="height: 48px; width: auto; display: block;">
        </a>

        <div class="vu">
            <button class="vu-btn" type="button" aria-expanded="false" aria-controls="vu-drop" aria-label="Account">
                @auth
                    <span>{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                @else
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
                    </svg>
                @endauth
            </button>
            <div class="vu-drop" id="vu-drop" hidden>
                @auth
                    <p>{{ auth()->user()->name }}</p>
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}">Dashboard</a>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    @endif
                @else
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}">Login</a>
                    <a href="{{ Route::has('register') ? route('register') : url('/register') }}">Create Account</a>
                @endauth
            </div>
        </div>

        <button class="menu" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
        <nav id="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('our.philosophy') }}" class="{{ request()->routeIs('our.philosophy') ? 'active' : '' }}">Our Philosophy</a>
            <a href="{{ route('vastu.shastra') }}" class="{{ request()->routeIs('vastu.shastra') ? 'active' : '' }}">Vastu Shastra</a>
            <a href="{{ route('vedic.astrology') }}" class="{{ request()->routeIs('vedic.astrology') ? 'active' : '' }}">Vedic Astrology</a>
            <a href="{{ route('astro.vastu') }}" class="{{ request()->routeIs('astro.vastu') ? 'active' : '' }}">Astro-Vastu</a>
            <a href="{{ route('interior.design') }}" class="{{ request()->routeIs('interior.design') ? 'active' : '' }}">Interior Design</a>
            <a href="{{ route('our.approach') }}" class="{{ request()->routeIs('our.approach') ? 'active' : '' }}">Our Approach</a>
            <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio') ? 'active' : '' }}">Portfolio</a>
            <a href="{{ route('insights') }}" class="{{ request()->routeIs('insights') ? 'active' : '' }}">Insights</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            <a href="{{ route('veda.score') }}" class="nav-veda-mobile" style="background:#FF6B00;color:#fff;padding:6px 12px;border-radius:6px;font-weight:700;">Check Veda Score FREE</a>
        </nav>
    </div>
</header>

<style>
    #site-header { position: relative; z-index: 900 !important; overflow: visible !important; }
    #site-header > div, #site-header .vu { overflow: visible !important; }
    header .vu { position: relative; order: 3; flex: 0 0 auto; margin-left: 12px; }
    header .vu-btn { width: 38px; height: 38px; padding: 0; border-radius: 50%; border: 1px solid #B4935D; background: transparent; color: #263B32; display: flex; align-items: center; justify-content: center; font-weight: 700; cursor: pointer; transition: background .25s, color .25s; }
    header .vu-btn:hover, header .vu-btn[aria-expanded="true"] { background: #263B32; color: #F4F0E7; }
    header .vu-drop { position: absolute; right: 0; top: calc(100% + 10px); z-index: 1000; min-width: 180px; padding: 8px; background: #fffdf8; border: 1px solid #e3d9c3; border-top: 3px solid #B4935D; border-radius: 8px; box-shadow: 0 12px 30px rgba(0,0,0,.14); }
    header .vu-drop[hidden] { display: none; }
    header .vu-drop a, header .vu-drop button { display: block; width: 100%; margin: 0; padding: 10px 12px; border: 0; border-radius: 5px; background: none; color: #263B32; font: 600 14px 'Manrope', Arial, sans-serif; text-align: left; text-decoration: none; white-space: nowrap; cursor: pointer; }
    header .vu-drop a:hover, header .vu-drop button:hover { background: #F4F0E7; }
    header .vu-drop p { margin: 0; padding: 8px 12px; border-bottom: 1px solid #e3d9c3; color: #85693a; font-size: 13px; }
    header .vu-drop form { margin: 0; }

    .top .wrap { align-items: center; }
    .top .top-links { display: inline-flex; align-items: center; gap: 16px; }
    .top .top-veda { background: #FF6B00; color: #fff; padding: 3px 10px; border-radius: 5px; font-weight: 700; font-size: 12px; line-height: 1.4; white-space: nowrap; transition: background .2s; }
    .top .top-veda:hover { background: #e85d00; color: #fff; }
    @@media (min-width: 901px) {
        header #nav a.nav-veda-mobile { display: none; }
    }
    @@media (max-width: 900px) {
        .top .top-veda { display: none; }
        header .vu { order: 0; margin-left: auto; margin-right: 10px; }
        header .bar .menu { margin-left: 0; }
    }
</style>

<script>
    (function () {
        var btn = document.querySelector('header .menu');
        var nav = document.getElementById('nav');
        var userBtn = document.querySelector('header .vu-btn');
        var drop = document.getElementById('vu-drop');

        function closeUser() {
            if (!drop) return;
            drop.hidden = true;
            userBtn.setAttribute('aria-expanded', 'false');
        }

        if (btn && nav) {
            btn.addEventListener('click', function () {
                var isOpen = nav.classList.toggle('open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                closeUser();
            });
        }

        if (userBtn && drop) {
            userBtn.addEventListener('click', function () {
                drop.hidden = !drop.hidden;
                userBtn.setAttribute('aria-expanded', drop.hidden ? 'false' : 'true');
            });
            document.addEventListener('click', function (e) {
                if (!e.target.closest('header .vu')) closeUser();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeUser();
            });
        }
    })();
</script>