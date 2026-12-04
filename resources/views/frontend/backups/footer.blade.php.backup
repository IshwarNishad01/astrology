@php
    $generalSettings = \App\Models\Setting::whereIn('key', [
        'logo',
        'dark_logo',
        'app_name',
        'support_email',
        'support_mobile',
        'address',
        'copyright',
        'facebook',
        'instagram',
        'youtube',
        'telegram',
        'twitter',
        'linkedin',
        'website'
    ])->pluck('value', 'key')->toArray();

    $footerLogo = $generalSettings['logo'] ?? ($generalSettings['dark_logo'] ?? null);
    $appName = !empty($generalSettings['app_name']) ? $generalSettings['app_name'] : config('app.name', 'ASTROLOGY');
    $supportMobile = $generalSettings['support_mobile'] ?? '';
    $supportEmail = $generalSettings['support_email'] ?? '';
    $address = $generalSettings['address'] ?? '';
    $copyright = $generalSettings['copyright'] ?? '';
@endphp

<section class="as_footer_wrapper as_padderTop80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                {{-- Footer Columns --}}
                <div class="as_footer_inner as_padderTop10 as_padderBottom40">
                    <div class="row">

                        {{-- 1. Brand, About & Social Media Links --}}
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="as_footer_widget">
                                <div class="as_footer_logo">
                                    <a href="{{ route('home') }}">
                                        <img src="{{ $footerLogo ? asset('storage/' . $footerLogo) : asset('assets/images/strategic-astro-vastu-logo.svg') }}"
                                            alt="{{ $appName }}" class="as_footer_logo_img">
                                    </a>
                                </div>
                                <p class="as_footer_desc">
                                    Ancient Vedic Astrology &amp; Vastu Shastra combined with modern AI-driven spatial planning for homes, businesses, and lives in harmony.
                                </p>
                                <div class="as_footer_badges">
                                    <span class="as_footer_pill">🧭 Vastu Audit</span>
                                    <span class="as_footer_pill">🪷 Vedic Jyotish</span>
                                    <span class="as_footer_pill">🛋️ Modern Interiors</span>
                                </div>

                                {{-- Social Links (Dynamic from Admin Panel > Social Settings) --}}
                                @php
                                    $hasSocial = !empty($generalSettings['facebook']) || !empty($generalSettings['instagram']) || 
                                                 !empty($generalSettings['youtube']) || !empty($generalSettings['telegram']) || 
                                                 !empty($generalSettings['twitter']) || !empty($generalSettings['linkedin']) || 
                                                 !empty($generalSettings['website']);
                                @endphp
                                @if($hasSocial)
                                    <div class="as_footer_social">
                                        @if(!empty($generalSettings['facebook']))
                                            <a href="{{ $generalSettings['facebook'] }}" target="_blank" rel="noopener noreferrer" class="as_social_icon" title="Facebook" aria-label="Facebook">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M22.675 0h-21.35C.595 0 0 .595 0 1.326v21.348C0 23.405.595 24 1.326 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.595 1.323-1.326V1.326C24 .595 23.405 0 22.675 0z"/></svg>
                                            </a>
                                        @endif
                                        @if(!empty($generalSettings['instagram']))
                                            <a href="{{ $generalSettings['instagram'] }}" target="_blank" rel="noopener noreferrer" class="as_social_icon" title="Instagram" aria-label="Instagram">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                            </a>
                                        @endif
                                        @if(!empty($generalSettings['youtube']))
                                            <a href="{{ $generalSettings['youtube'] }}" target="_blank" rel="noopener noreferrer" class="as_social_icon" title="YouTube" aria-label="YouTube">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                            </a>
                                        @endif
                                        @if(!empty($generalSettings['telegram']))
                                            <a href="{{ $generalSettings['telegram'] }}" target="_blank" rel="noopener noreferrer" class="as_social_icon" title="Telegram" aria-label="Telegram">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.939z"/></svg>
                                            </a>
                                        @endif
                                        @if(!empty($generalSettings['twitter']))
                                            <a href="{{ $generalSettings['twitter'] }}" target="_blank" rel="noopener noreferrer" class="as_social_icon" title="X (Twitter)" aria-label="X (Twitter)">
                                                <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                            </a>
                                        @endif
                                        @if(!empty($generalSettings['linkedin']))
                                            <a href="{{ $generalSettings['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="as_social_icon" title="LinkedIn" aria-label="LinkedIn">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                            </a>
                                        @endif
                                        @if(!empty($generalSettings['website']))
                                            <a href="{{ $generalSettings['website'] }}" target="_blank" rel="noopener noreferrer" class="as_social_icon" title="Website" aria-label="Website">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm1 2c3.138.565 5.688 2.679 6.643 5.568-.838-.186-1.921-.354-3.238-.458-.452-2.029-1.701-4.004-3.405-5.11zm-2 0c-1.704 1.106-2.953 3.081-3.405 5.11-1.317.104-2.4.272-3.238.458.955-2.889 3.505-5.003 6.643-5.568zm-7.643 7.568c.553-.131 1.258-.258 2.115-.369-.253 1.503-.472 3.197-.472 4.801 0 1.604.219 3.298.472 4.801-.857-.111-1.562-.238-2.115-.369-1.464-1.849-2.357-4.179-2.357-6.864 0-2.685.893-5.015 2.357-6.864zm9.643 12.432c-1.704-1.106-2.953-3.081-3.405-5.11 1.317-.104 2.4-.272 3.238-.458-.955 2.889-3.505 5.003-6.643 5.568zm2 0c3.138-.565 5.688-2.679 6.643-5.568-.838.186-1.921.354-3.238.458-.452 2.029-1.701 4.004-3.405 5.11zm3.643-7.568c-.253-1.503-.472-3.197-.472-4.801 0-1.604.219-3.298.472-4.801.857.111 1.562.238 2.115.369 1.464 1.849 2.357 4.179 2.357 6.864 0 2.685-.893 5.015-2.357 6.864-.553.131-1.258.258-2.115.369z"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- 2. Quick Links --}}
                        <div class="col-lg-2 col-md-6 col-6">
                            <div class="as_footer_widget">
                                <h3 class="as_footer_heading">Quick Links</h3>
                                <ul>
                                    <li><a href="{{ route('home') }}">Home</a></li>
                                    <li><a href="{{ route('about') }}">About Us</a></li>
                                    <li><a href="{{ route('service') }}">Services &amp; Pricing</a></li>
                                    <li><a href="{{ route('shop') }}">Spiritual Shop</a></li>
                                    <li><a href="{{ route('blogs') }}">Blog &amp; Insights</a></li>
                                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>

                        {{-- 3. Our Services --}}
                        <div class="col-lg-3 col-md-6 col-6">
                            <div class="as_footer_widget">
                                <h3 class="as_footer_heading">Our Services</h3>
                                <ul>
                                    <li><a href="{{ route('service.details', ['slug' => 'vastu-review']) }}">Vastu Review</a></li>
                                    <li><a href="{{ route('service.details', ['slug' => 'vastu-interior']) }}">Vastu + Interior Concept</a></li>
                                    <li><a href="{{ route('service.details', ['slug' => 'complete-astro-vastu']) }}">Complete Astro-Vastu</a></li>
                                    <li><a href="{{ route('service.details', ['slug' => 'astrology-consultation']) }}">Astrology Consultation</a></li>
                                    <li><a href="{{ route('service.details', ['slug' => 'astrology-report']) }}">Detailed Astrology Report</a></li>
                                    <li><a href="{{ route('service.details', ['slug' => 'commercial-vastu']) }}">Commercial Projects</a></li>
                                </ul>
                            </div>
                        </div>

                        {{-- 4. Contact & Consultation (Dynamic from General Settings) --}}
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="as_footer_widget">
                                <h3 class="as_footer_heading">Get in Touch</h3>
                                <ul class="as_contact_list">
                                    @if(!empty($address))
                                        <li>
                                            <img src="{{ asset('assets/images/svg/map.svg') }}" alt="Address">
                                            <p>{{ $address }}</p>
                                        </li>
                                    @endif
                                    @if(!empty($supportMobile))
                                        <li>
                                            <img src="{{ asset('assets/images/svg/phone.svg') }}" alt="Phone">
                                            <p>
                                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $supportMobile) }}">{{ $supportMobile }}</a>
                                            </p>
                                        </li>
                                    @endif
                                    @if(!empty($supportEmail))
                                        <li>
                                            <img src="{{ asset('assets/images/svg/mail.svg') }}" alt="Email">
                                            <p>
                                                <a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a>
                                            </p>
                                        </li>
                                    @endif
                                </ul>
                                <a href="{{ route('appoinment') }}" class="as_footer_cta_btn">
                                    <span>📅</span> Book Consultation
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Copyright & Legal Links Bar (Dynamic from General Settings) --}}
                <div class="as_copyright_wrapper">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-6 col-12 text-md-start text-center p-0">
                            @if(!empty($copyright))
                                @if(stripos($copyright, 'copyright') !== false || stripos($copyright, '©') !== false)
                                    <p class="mb-0">{{ $copyright }}</p>
                                @else
                                    <p class="mb-0">Copyright &copy; {{ date('Y') }} {{ $copyright }}. All Rights Reserved.</p>
                                @endif
                            @else
                                <p class="mb-0">Copyright &copy; {{ date('Y') }} {{ $appName }}. All Rights Reserved.</p>
                            @endif
                        </div>
                        <div class="col-md-6 col-12 text-md-end text-center as_footer_legal_links p-0">
                            <a href="{{ route('privacy') }}">Privacy Policy</a>
                            <span>•</span>
                            <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
                            <span>•</span>
                            <a href="{{ route('contact') }}">Support</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
