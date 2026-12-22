{{-- Mobile Offcanvas Navigation Sidebar (Triggered by 3-dots button on small devices) --}}
<div class="offcanvas offcanvas-end d-lg-none as_mobile_sidebar" tabindex="-1" id="mobileNavSidebar"
    aria-labelledby="mobileNavSidebarLabel">
    <div class="offcanvas-header">
        <div class="d-flex align-items-center gap-2">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#c59b45">
                <circle cx="12" cy="5" r="2.5" />
                <circle cx="12" cy="12" r="2.5" />
                <circle cx="12" cy="19" r="2.5" />
            </svg>
            <h5 class="offcanvas-title" id="mobileNavSidebarLabel">Menu</h5>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="as_mobile_nav_list list-unstyled mb-0">
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            </li>
            <li>
                <a href="{{ route('our.philosophy') }}" class="{{ request()->routeIs('our.philosophy') ? 'active' : '' }}">Our Philosophy</a>
            </li>
            <li>
                <a href="{{ route('vastu.shastra') }}" class="{{ request()->routeIs('vastu.shastra') ? 'active' : '' }}">Vastu Shastra</a>
            </li>
            <li>
                <a href="{{ route('vedic.astrology') }}" class="{{ request()->routeIs('vedic.astrology') ? 'active' : '' }}">Vedic Astrology</a>
            </li>
            <li>
                <a href="{{ route('astro.vastu') }}" class="{{ request()->routeIs('astro.vastu') ? 'active' : '' }}">Astro-Vastu</a>
            </li>
            <li>
                <a href="{{ route('interior.design') }}" class="{{ request()->routeIs('interior.design') ? 'active' : '' }}">Interior Design</a>
            </li>
            <li>
                <a href="{{ route('our.approach') }}" class="{{ request()->routeIs('our.approach') ? 'active' : '' }}">Our Approach</a>
            </li>
            <li>
                <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio') ? 'active' : '' }}">Portfolio</a>
            </li>
            <li>
                <a href="{{ route('insights') }}" class="{{ request()->routeIs('insights') ? 'active' : '' }}">Insights</a>
            </li>
            <li>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            </li>
            <li>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </li>
            <li>
                <a href="{{ route('veda.score') }}" class="{{ request()->routeIs('veda.score') ? 'active' : '' }}">Check Veda Score FREE</a>
            </li>
        </ul>

        <div class="as_mobile_nav_footer mt-4 pt-3">
            <a href="{{ route('appointment') }}" class="as_btn w-100 text-center d-block py-2">Book Consultation</a>
        </div>
        <div class="as_mobile_nav_footer mt-4 pt-3">
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="as_btn w-100 text-center d-block py-2">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="as_btn w-100 text-center d-block py-2">Login</a>
            @endauth
        </div>
    </div>
</div>
