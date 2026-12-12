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
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About the
                    Advisor</a>
            </li>
            {{-- <li class="as_mobile_has_submenu">
                <a class="d-flex align-items-center justify-content-between" data-bs-toggle="collapse" href="#mobilePagesCollapse" role="button" aria-expanded="false" aria-controls="mobilePagesCollapse">
                    <span>Pages</span>
                    <i class="fa-solid fa-chevron-down as_chevron"></i>
                </a>
                <div class="collapse" id="mobilePagesCollapse">
                    <ul class="list-unstyled as_mobile_submenu">
                        <li><a href="{{ route('service') }}">Consulting Services</a></li>
                        <li><a href="{{ route('service.details') }}">Service Details</a></li>
                        <li><a href="{{ route('appoinment') }}">Book Consultation</a></li>
                        <li><a href="{{ route('error') }}">404</a></li>
                    </ul>
                </div>
            </li> --}}
            <li>
                <a href="{{ route('service') }}"
                    class="{{ request()->routeIs('service') ? 'active' : '' }}">Services</a>
            </li>
            <li class="as_mobile_has_submenu">
                <a class="d-flex align-items-center justify-content-between" data-bs-toggle="collapse"
                    href="#mobileShopCollapse" role="button" aria-expanded="false" aria-controls="mobileShopCollapse">
                    <span>Shop</span>
                    <i class="fa-solid fa-chevron-down as_chevron"></i>
                </a>
                <div class="collapse" id="mobileShopCollapse">
                    <ul class="list-unstyled as_mobile_submenu">
                        <li><a href="{{ route('shop') }}">Shop</a></li>
                        <li><a href="{{ route('shop.details') }}">Shop Single</a></li>
                    </ul>
                </div>
            </li>
            <li class="as_mobile_has_submenu">
                <a class="d-flex align-items-center justify-content-between" data-bs-toggle="collapse"
                    href="#mobileInsightsCollapse" role="button" aria-expanded="false"
                    aria-controls="mobileInsightsCollapse">
                    <span>Insights</span>
                    <i class="fa-solid fa-chevron-down as_chevron"></i>
                </a>
                <div class="collapse" id="mobileInsightsCollapse">
                    <ul class="list-unstyled as_mobile_submenu">
                        <li><a href="{{ route('blog') }}">Insights</a></li>
                        <li><a href="{{ route('blog.details') }}">Blog Single</a></li>
                    </ul>
                </div>
            </li>
            <li>
                <a href="{{ route('blogs') }}"
                    class="{{ request()->routeIs('blogs*') || request()->routeIs('blog*') ? 'active' : '' }}">Blogs</a>
            </li>
            <li>
                <a href="{{ route('contact') }}"
                    class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </li>
        </ul>

        <div class="as_mobile_nav_footer mt-4 pt-3">
            <a href="{{ route('appoinment') }}" class="as_btn w-100 text-center d-block py-2">Book Consultation</a>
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
