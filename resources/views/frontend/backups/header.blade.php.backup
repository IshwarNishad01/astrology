@php
    $headerLogo =
        \App\Models\Setting::where('key', 'logo')->value('value') ??
        \App\Models\Setting::where('key', 'dark_logo')->value('value');
    $headerPhone = \App\Models\Setting::where('key', 'support_mobile')->value('value') ?: '';
@endphp
<section class="as_header_wrapper">
    {{-- Top Cosmic Marquee Strip (Continuous Running Announcement Ticker) --}}
    <div class="as_top_marquee_bar">
        <div class="container-fluid px-xl-5 px-lg-4 px-2 d-flex align-items-center" style="max-width: 1440px;">
            <div class="as_top_chakra_seal d-flex align-items-center">
                <svg class="as_spinning_chakra" viewBox="0 0 500 500" width="18" height="18" fill="none">
                    <g stroke="#f3d489" stroke-width="3">
                        <circle cx="250" cy="250" r="210" />
                        <circle cx="250" cy="250" r="178" />
                        <circle cx="250" cy="250" r="142" />
                        <circle cx="250" cy="250" r="90" />
                        <path d="M250 28 C300 100 300 150 250 250 C200 150 200 100 250 28Z" />
                        <path d="M250 472 C300 400 300 350 250 250 C200 350 200 400 250 472Z" />
                        <path d="M28 250 C100 200 150 200 250 250 C150 300 100 300 28 250Z" />
                        <path d="M472 250 C400 200 350 200 250 250 C350 300 400 300 472 250Z" />
                        <g transform="rotate(45 250 250)">
                            <path d="M250 28 C300 100 300 150 250 250 C200 150 200 100 250 28Z" />
                            <path d="M250 472 C300 400 300 350 250 250 C200 350 200 400 250 472Z" />
                            <path d="M28 250 C100 200 150 200 250 250 C150 300 100 300 28 250Z" />
                            <path d="M472 250 C400 200 350 200 250 250 C350 300 400 300 472 250Z" />
                        </g>
                        <circle cx="250" cy="250" r="35" />
                        <circle cx="250" cy="250" r="14" fill="#f3d489" />
                    </g>
                </svg>
                <span class="as_top_seal_text d-none d-sm-inline">VEDA FLOW</span>
            </div>

            <div class="as_top_marquee_wrapper">
                <div class="as_top_marquee_track">
                    <span class="as_top_marquee_item">
                        <strong class="as_gold_glow">✨ VEDA VASTU ✨</strong>
                        <span class="as_bullet">•</span> Strategic Astro-Vastu Consulting
                        <span class="as_bullet">•</span> <strong class="as_gold_glow">100% Non-Demolition
                            Remedies</strong>
                        <span class="as_bullet">•</span> Executive Destiny Mapping
                        <span class="as_bullet">•</span> Corporate &amp; Residential Vastu Audit
                        @if ($headerPhone)
                            <span class="as_bullet">•</span> Call/WhatsApp: <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $headerPhone) }}" target="_blank"
                                class="as_top_ticker_link">{{ $headerPhone }}</a>
                        @endif
                        <span class="as_bullet">•</span> Live Online &amp; In-Person Consultation
                    </span>
                    <span class="as_top_marquee_item" aria-hidden="true">
                        <strong class="as_gold_glow">✨ VEDA VASTU ✨</strong>
                        <span class="as_bullet">•</span> Strategic Astro-Vastu Consulting
                        <span class="as_bullet">•</span> <strong class="as_gold_glow">100% Non-Demolition
                            Remedies</strong>
                        <span class="as_bullet">•</span> Executive Destiny Mapping
                        <span class="as_bullet">•</span> Corporate &amp; Residential Vastu Audit
                        @if ($headerPhone)
                            <span class="as_bullet">•</span> Call/WhatsApp: <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $headerPhone) }}" target="_blank"
                                class="as_top_ticker_link">{{ $headerPhone }}</a>
                        @endif
                        <span class="as_bullet">•</span> Live Online &amp; In-Person Consultation
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-xl-5 px-lg-4 px-3" style="max-width: 1440px;">
        <div class="row align-items-center justify-content-between flex-nowrap py-2 py-lg-0">
            <div class="col-auto">
                <div class="as_logo">
                    <a href="{{ route('home') }}" class="d-inline-block">
                        <img src="{{ $headerLogo ? asset('storage/' . $headerLogo) : asset('assets/images/strategic-astro-vastu-logo.svg') }}"
                            alt="Strategic Astro-Vastu" class="as_header_logo_img">
                    </a>
                </div>
            </div>

            <div class="col-auto d-flex justify-content-end align-items-center">
                <div class="as_right_info">
                    {{-- Mobile 3-Dots Button (Small Devices Only: <= 991px) --}}
                    <button class="as_mobile_toggle_btn d-inline-flex d-lg-none" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#mobileNavSidebar" aria-controls="mobileNavSidebar"
                        aria-label="Toggle navigation">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="#c59b45">
                            <circle cx="12" cy="5" r="2.5" />
                            <circle cx="12" cy="12" r="2.5" />
                            <circle cx="12" cy="19" r="2.5" />
                        </svg>
                    </button>

                    {{-- Desktop Menu (>= 992px) --}}
                    <div class="as_menu_wrapper d-none d-lg-block">
                        <div class="as_menu">
                            <ul>
                                <li><a href="{{ route('home') }}"
                                        class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                                <li><a href="{{ route('about') }}"
                                        class="{{ request()->routeIs('about') ? 'active' : '' }}">About the Advisor</a>
                                </li>
                                {{-- <li><a href="javascript:;">pages</a>
                                    <ul class="as_submenu">
                                        <li><a href="{{ route('service') }}">Consulting Services</a></li>
                                        <li><a href="{{ route('service.details') }}">Service Details</a></li>
                                        <li><a href="{{ route('appoinment') }}">Book Consultation</a></li>
                                        <li><a href="{{ route('error') }}">404</a></li>
                                    </ul>
                                </li> --}}
                                <li><a href="{{ route('service') }}"
                                        class="{{ request()->routeIs('service') ? 'active' : '' }}">Services</a></li>
                                <li><a href="javascript:;">shop</a>
                                    <ul class="as_submenu">
                                        <li><a href="{{ route('shop') }}">Shop</a></li>
                                        <li><a href="{{ route('shop.details') }}">Shop Single</a></li>
                                    </ul>
                                </li>
                                {{-- <li><a href="javascript:;">Insights</a>
                                    <ul class="as_submenu">
                                        <li><a href="{{ route('blog') }}">Insights</a></li>
                                        <li><a href="{{ route('blog.details') }}">blog single</a></li>
                                    </ul>
                                </li> --}}
                                <li><a href="{{ route('blogs') }}"
                                        class="{{ request()->routeIs('blogs*') || request()->routeIs('blog*') ? 'active' : '' }}">Blogs</a>
                                </li>
                                <li><a href="{{ route('contact') }}"
                                        class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
                                <li class="as_auth_nav_btn">
                                    <a href="{{ route('appoinment') }}" class="as_btn">Book Consultation</a>
                                </li>
                                <li class="as_auth_nav_btn">
                                    @auth
                                        <a href="{{ route('dashboard') }}" class="as_btn">Dashboard</a>
                                    @else
                                        <a href="{{ route('login') }}" class="as_btn">Login</a>
                                    @endauth
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
