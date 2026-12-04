    <div class="top">
        <div class="wrap"><span><span class="in">India | </span>Global Consultancy (Remote &amp; In-Person)</span><a
                href="{{ route('appoinment') }}">Book a Private Consultation</a></div>
    </div>
    <header>
        <div class="bar">
            <a class="logo" href="{{ route('home') }}">
                <img src="{{ custom_asset('assets/images/veda-vastu-logo-dark.png') }}" alt="Veda Vastu Design Studio" style="height: 48px; width: auto; display: block;">
            </a>
            <button class="menu" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
            <nav id="nav"><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a><a href="{{ route('our.philosophy') }}" class="{{ request()->routeIs('our.philosophy') ? 'active' : '' }}">Our Philosophy</a><a
                    href="{{ route('vastu.shastra') }}" class="{{ request()->routeIs('vastu.shastra') ? 'active' : '' }}">Vastu Shastra</a><a href="{{ route('vedic.astrology') }}" class="{{ request()->routeIs('vedic.astrology') ? 'active' : '' }}">Vedic Astrology</a><a href="{{ route('interior.design') }}" class="{{ request()->routeIs('interior.design') ? 'active' : '' }}">Interior
                    Design</a><a href="{{ route('our.approach') }}" class="{{ request()->routeIs('our.approach') ? 'active' : '' }}">Our Approach</a><a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio') ? 'active' : '' }}">Portfolio</a><a
                    href="{{ route('insights') }}" class="{{ request()->routeIs('insights') ? 'active' : '' }}">Insights</a><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></nav>
        </div>
    </header>
    <script>
        (function () {
            var btn = document.querySelector('header .menu');
            var nav = document.getElementById('nav');
            if (!btn || !nav) return;
            btn.addEventListener('click', function () {
                var isOpen = nav.classList.toggle('open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        })();
    </script>
