@extends('frontend.layouts.app') 
@section('title', 'Consulting Services & Pricing | Strategic Astro-Vastu') 

@section('content')
<div class="as_main_wrapper as_service_page">

    {{-- Breadcrumb Banner (Theme Standard) --}}
    <section class="as_breadcrum_wrapper as_reveal">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1>Consulting Services &amp; Packages</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li>Services &amp; Pricing</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Services Section --}}
    <section class="as_service_wrapper as_padderTop80 as_padderBottom80 as_reveal">
        <div class="container">
            
            {{-- 5 Core Service Pillars Showcase (1 Row) --}}
            <div class="as_five_cards_row">
                <a href="{{ route('service.details', ['slug' => 'vastu-review']) }}" class="as_pillar_card">
                    <span class="as_pillar_num">01</span>
                    <div class="as_pillar_icon_box">
                        <i class="fa-solid fa-compass"></i>
                    </div>
                    <h4 class="as_pillar_title">Vastu Consultancy</h4>
                    <p class="as_pillar_desc">Residential &amp; Commercial Energy Audit</p>
                    <span class="as_pillar_arrow">Explore &rarr;</span>
                </a>

                <a href="{{ route('service.details', ['slug' => 'astrology-consultation']) }}" class="as_pillar_card">
                    <span class="as_pillar_num">02</span>
                    <div class="as_pillar_icon_box">
                        <i class="fa-solid fa-star-and-crescent"></i>
                    </div>
                    <h4 class="as_pillar_title">Vedic Astrology</h4>
                    <p class="as_pillar_desc">Horoscope &amp; Planetary Timing</p>
                    <span class="as_pillar_arrow">Explore &rarr;</span>
                </a>

                <a href="{{ route('service.details', ['slug' => 'vastu-interior']) }}" class="as_pillar_card">
                    <span class="as_pillar_num">03</span>
                    <div class="as_pillar_icon_box">
                        <i class="fa-solid fa-couch"></i>
                    </div>
                    <h4 class="as_pillar_title">Interior Design</h4>
                    <p class="as_pillar_desc">Vastu-Aligned Space Planning</p>
                    <span class="as_pillar_arrow">Explore &rarr;</span>
                </a>

                <a href="{{ route('service.details', ['slug' => 'complete-astro-vastu']) }}" class="as_pillar_card">
                    <span class="as_pillar_num">04</span>
                    <div class="as_pillar_icon_box">
                        <i class="fa-solid fa-cube"></i>
                    </div>
                    <h4 class="as_pillar_title">AI Visualization &amp; 3D Layouts</h4>
                    <p class="as_pillar_desc">Photorealistic 3D Concept Renders</p>
                    <span class="as_pillar_arrow">Explore &rarr;</span>
                </a>

                <a href="{{ route('service.details', ['slug' => 'onsite-vastu-visit']) }}" class="as_pillar_card">
                    <span class="as_pillar_num">05</span>
                    <div class="as_pillar_icon_box">
                        <i class="fa-solid fa-earth-americas"></i>
                    </div>
                    <h4 class="as_pillar_title">India &amp; Global Clients</h4>
                    <p class="as_pillar_desc">Remote &amp; On-Site Consultations</p>
                    <span class="as_pillar_arrow">Explore &rarr;</span>
                </a>
            </div>

            {{-- Section Title with Theme Decorative Flourish --}}
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="as_heading as_heading_center">Service Packages &amp; Pricing</h1>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                            <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"></image>
                        </svg>
                    </span>
                    <p class="as_font14 as_padderTop20 as_padderBottom40">
                        Ancient Vedic Wisdom Meets Modern Spatial Science &bull; 100% Non-Demolition Remedies &bull; Precision Energy Alignment
                    </p>
                </div>
            </div>



            {{-- 3 Flagship Pricing Package Cards in 1 Row (Exact Reference Image Content & Theme Harmonized) --}}
            <div class="row g-4 mb-5">
                {{-- Package 1: Vastu Review --}}
                @php $pkg1 = $allServices['vastu-review'] ?? null; @endphp
                @if($pkg1)
                <div class="col-lg-4 col-md-6">
                    <div class="as_pricing_card">
                        <div class="as_pricing_header">
                            <div class="as_pricing_badge">1</div>
                            <div class="as_pricing_title_wrap">
                                <h3 class="as_pricing_title">
                                    <a href="{{ route('service.details', ['slug' => $pkg1['slug']]) }}">{{ $pkg1['title'] }}</a>
                                </h3>
                                <p class="as_pricing_subtitle">{{ $pkg1['tagline'] }}</p>
                            </div>
                        </div>

                        <div class="as_pricing_img_box">
                            <img src="{{ custom_asset($pkg1['image'] ?? 'assets/images/package_vastu_review.jpg') }}" alt="{{ $pkg1['title'] }}">
                        </div>

                        <ul class="as_pricing_checklist">
                            @foreach($pkg1['deliverables'] as $item)
                                <li>
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="as_pricing_bottom_box">
                            <div class="as_pricing_amount">{{ $pkg1['price'] }}</div>
                            <p class="as_pricing_scope">{{ $pkg1['price_note'] }}</p>
                        </div>

                        <div class="as_pricing_actions">
                            <a href="{{ route('appoinment') }}" class="as_btn">Book Now</a>
                            <a href="{{ route('service.details', ['slug' => $pkg1['slug']]) }}" class="as_btn_outline">View Details</a>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Package 2: Vastu + Interior Concept --}}
                @php $pkg2 = $allServices['vastu-interior'] ?? null; @endphp
                @if($pkg2)
                <div class="col-lg-4 col-md-6">
                    <div class="as_pricing_card">
                        <div class="as_pricing_header">
                            <div class="as_pricing_badge">2</div>
                            <div class="as_pricing_title_wrap">
                                <h3 class="as_pricing_title">
                                    <a href="{{ route('service.details', ['slug' => $pkg2['slug']]) }}">{{ $pkg2['title'] }}</a>
                                </h3>
                                <p class="as_pricing_subtitle">{{ $pkg2['tagline'] }}</p>
                            </div>
                        </div>

                        <div class="as_pricing_img_box">
                            <img src="{{ custom_asset($pkg2['image'] ?? 'assets/images/package_vastu_interior.jpg') }}" alt="{{ $pkg2['title'] }}">
                        </div>

                        <ul class="as_pricing_checklist">
                            @foreach($pkg2['deliverables'] as $item)
                                <li>
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="as_pricing_bottom_box">
                            <div class="as_pricing_amount">{{ $pkg2['price'] }}</div>
                            <p class="as_pricing_scope">{{ $pkg2['price_note'] }}</p>
                        </div>

                        <div class="as_pricing_actions">
                            <a href="{{ route('appoinment') }}" class="as_btn">Book Now</a>
                            <a href="{{ route('service.details', ['slug' => $pkg2['slug']]) }}" class="as_btn_outline">View Details</a>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Package 3: Complete Astro-Vastu Design Advisory --}}
                @php $pkg3 = $allServices['complete-astro-vastu'] ?? null; @endphp
                @if($pkg3)
                <div class="col-lg-4 col-md-12">
                    <div class="as_pricing_card">
                        <div class="as_pricing_header">
                            <div class="as_pricing_badge">3</div>
                            <div class="as_pricing_title_wrap">
                                <h3 class="as_pricing_title">
                                    <a href="{{ route('service.details', ['slug' => $pkg3['slug']]) }}">{{ $pkg3['title'] }}</a>
                                </h3>
                                <p class="as_pricing_subtitle">{{ $pkg3['tagline'] }}</p>
                            </div>
                        </div>

                        <div class="as_pricing_img_box">
                            <img src="{{ custom_asset($pkg3['image'] ?? 'assets/images/package_astro_vastu.jpg') }}" alt="{{ $pkg3['title'] }}">
                        </div>

                        <ul class="as_pricing_checklist">
                            @foreach($pkg3['deliverables'] as $item)
                                <li>
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="as_pricing_bottom_box">
                            <div class="as_pricing_amount">{{ $pkg3['price'] }}</div>
                            <p class="as_pricing_scope">{{ $pkg3['price_note'] }}</p>
                        </div>

                        <div class="as_pricing_actions">
                            <a href="{{ route('appoinment') }}" class="as_btn">Book Now</a>
                            <a href="{{ route('service.details', ['slug' => $pkg3['slug']]) }}" class="as_btn_outline">View Details</a>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- 2. ADDITIONAL SERVICES (Specialized Consultations & Reports) --}}
            <div class="row mt-5 mb-4">
                <div class="col-12 text-center as_services_section_heading">
                    <h2>Additional Services</h2>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="240" height="15" viewBox="0 0 240 15">
                            <image id="Vector_Smart_Object" data-name="Vector Smart Object" width="240" height="15" xlink:href="data:img/png;base64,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"></image>
                        </svg>
                    </span>
                    <p class="as_font14 as_padderTop20">Focused personal horoscope readings, physical site inspections, follow-ups, and bespoke commercial advisory.</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                {{-- Service 4: Astrology Consultation --}}
                @php $s4 = $allServices['astrology-consultation'] ?? null; @endphp
                @if($s4)
                <div class="col-lg-4 col-md-6 as_service_item" data-category="astrology">
                    <div class="as_spec_card">
                        <div class="as_spec_img_wrap">
                            <img src="{{ custom_asset($s4['image'] ?? 'assets/images/blog3.jpg') }}" alt="{{ $s4['title'] }}">
                        </div>
                        <div class="as_spec_body">
                            <span class="as_spec_badge">{{ $s4['badge'] }}</span>
                            <h4 class="as_spec_title">
                                <a href="{{ route('service.details', ['slug' => $s4['slug']]) }}">{{ $s4['title'] }}</a>
                            </h4>
                            <p class="as_spec_desc">{{ $s4['short_desc'] }}</p>
                            <div class="as_spec_price_row">
                                <div class="as_spec_price">{{ $s4['price'] }}</div>
                                <a href="{{ route('service.details', ['slug' => $s4['slug']]) }}" class="as_spec_link">View Details &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Service 5: Detailed Astrology Report --}}
                @php $s5 = $allServices['astrology-report'] ?? null; @endphp
                @if($s5)
                <div class="col-lg-4 col-md-6 as_service_item" data-category="astrology">
                    <div class="as_spec_card">
                        <div class="as_spec_img_wrap">
                            <img src="{{ custom_asset($s5['image'] ?? 'assets/images/blog_single2.jpg') }}" alt="{{ $s5['title'] }}">
                        </div>
                        <div class="as_spec_body">
                            <span class="as_spec_badge">{{ $s5['badge'] }}</span>
                            <h4 class="as_spec_title">
                                <a href="{{ route('service.details', ['slug' => $s5['slug']]) }}">{{ $s5['title'] }}</a>
                            </h4>
                            <p class="as_spec_desc">{{ $s5['short_desc'] }}</p>
                            <div class="as_spec_price_row">
                                <div class="as_spec_price">{{ $s5['price'] }}</div>
                                <a href="{{ route('service.details', ['slug' => $s5['slug']]) }}" class="as_spec_link">View Details &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Service 6: Follow-up Consultation --}}
                @php $s6 = $allServices['followup-consultation'] ?? null; @endphp
                @if($s6)
                <div class="col-lg-4 col-md-6 as_service_item" data-category="astrology">
                    <div class="as_spec_card">
                        <div class="as_spec_img_wrap">
                            <img src="{{ custom_asset($s6['image'] ?? 'assets/images/blog_single3.jpg') }}" alt="{{ $s6['title'] }}">
                        </div>
                        <div class="as_spec_body">
                            <span class="as_spec_badge">{{ $s6['badge'] }}</span>
                            <h4 class="as_spec_title">
                                <a href="{{ route('service.details', ['slug' => $s6['slug']]) }}">{{ $s6['title'] }}</a>
                            </h4>
                            <p class="as_spec_desc">{{ $s6['short_desc'] }}</p>
                            <div class="as_spec_price_row">
                                <div class="as_spec_price">{{ $s6['price'] }}</div>
                                <a href="{{ route('service.details', ['slug' => $s6['slug']]) }}" class="as_spec_link">View Details &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Service 7: On-Site Vastu Visit --}}
                @php $s7 = $allServices['onsite-vastu-visit'] ?? null; @endphp
                @if($s7)
                <div class="col-lg-6 col-md-6 as_service_item" data-category="vastu">
                    <div class="as_spec_card">
                        <div class="as_spec_img_wrap">
                            <img src="{{ custom_asset($s7['image'] ?? 'assets/images/prod1.jpg') }}" alt="{{ $s7['title'] }}">
                        </div>
                        <div class="as_spec_body">
                            <span class="as_spec_badge">{{ $s7['badge'] }}</span>
                            <h4 class="as_spec_title">
                                <a href="{{ route('service.details', ['slug' => $s7['slug']]) }}">{{ $s7['title'] }}</a>
                            </h4>
                            <p class="as_spec_desc">{{ $s7['short_desc'] }}</p>
                            <div class="as_spec_price_row">
                                <div class="as_spec_price">{{ $s7['price'] }}</div>
                                <a href="{{ route('service.details', ['slug' => $s7['slug']]) }}" class="as_spec_link">View Details &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Service 8: Commercial & Custom Projects --}}
                @php $s8 = $allServices['commercial-vastu'] ?? null; @endphp
                @if($s8)
                <div class="col-lg-6 col-md-12 as_service_item" data-category="corporate">
                    <div class="as_spec_card">
                        <div class="as_spec_img_wrap">
                            <img src="{{ custom_asset($s8['image'] ?? 'assets/images/prod2.jpg') }}" alt="{{ $s8['title'] }}">
                        </div>
                        <div class="as_spec_body">
                            <span class="as_spec_badge">{{ $s8['badge'] }}</span>
                            <h4 class="as_spec_title">
                                <a href="{{ route('service.details', ['slug' => $s8['slug']]) }}">{{ $s8['title'] }}</a>
                            </h4>
                            <p class="as_spec_desc">{{ $s8['short_desc'] }}</p>
                            <div class="as_spec_price_row">
                                <div class="as_spec_price">{{ $s8['price'] }}</div>
                                <a href="{{ route('service.details', ['slug' => $s8['slug']]) }}" class="as_spec_link">View Details &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- 3. ADD-ON SERVICES --}}
            <div class="row mt-5 mb-4">
                <div class="col-12 text-center as_services_section_heading">
                    <h2>Add-On Services &amp; Customized Enhancements</h2>
                    <p>Modular architectural and remedial add-ons tailored to your renovation, aesthetic, or timing requirements.</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="as_addon_box">
                        <div class="as_addon_icon"><i class="fa-solid fa-cube"></i></div>
                        <h5>3D Interior Visualisation</h5>
                        <p>Photorealistic 3D renders illustrating exact furniture layouts, lighting warmth, and Vastu color integration.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="as_addon_box">
                        <div class="as_addon_icon"><i class="fa-solid fa-house-chimney-window"></i></div>
                        <h5>Room-by-Room Detailed Design</h5>
                        <p>Granular millimeter-accurate layout guidance for living rooms, master bedrooms, kitchens, and mandirs.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="as_addon_box">
                        <div class="as_addon_icon"><i class="fa-solid fa-couch"></i></div>
                        <h5>Furniture &amp; Decor Selection</h5>
                        <p>Personalized shopping and styling assistance to pick compliant woods, upholstery fabrics, and art pieces.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="as_addon_box">
                        <div class="as_addon_icon"><i class="fa-solid fa-gem"></i></div>
                        <h5>Material &amp; Finish Suggestions</h5>
                        <p>Directional elemental guidance on flooring marbles, wall paints, metallic inlays, and glass placements.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="as_addon_box">
                        <div class="as_addon_icon"><i class="fa-solid fa-fingerprint"></i></div>
                        <h5>Name &amp; Numerology Balancing</h5>
                        <p>Chaldean and Pythagorean numerological analysis for family members, company brand names, and house numbers.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="as_addon_box">
                        <div class="as_addon_icon"><i class="fa-solid fa-hands-holding-circle"></i></div>
                        <h5>Implementation Support</h5>
                        <p>Continued guidance during contractor execution, helping verify remedy placements and alignment marks.</p>
                    </div>
                </div>
            </div>

            {{-- 4. OUR 6-STEP PROCESS --}}
            <div class="row mt-5 mb-4">
                <div class="col-12 text-center as_services_section_heading">
                    <h2>Our 6-Step Consultation Process</h2>
                    <p>A structured, collaborative pathway from floor plan discovery to long-term harmonious living.</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="as_process_step_card">
                        <span class="as_step_num">01</span>
                        <h5>Discovery</h5>
                        <p>Share your architectural plan, compass bearings, and primary goals.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="as_process_step_card">
                        <span class="as_step_num">02</span>
                        <h5>Plan Audit</h5>
                        <p>We map the 16 Vastu zones, directional axes, and resident horoscopes.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="as_process_step_card">
                        <span class="as_step_num">03</span>
                        <h5>Analysis</h5>
                        <p>Synthesize non-demolition remedies and functional design concepts.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="as_process_step_card">
                        <span class="as_step_num">04</span>
                        <h5>Live Session</h5>
                        <p>Interactive video consultation presenting drawings, reports, and remedies.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="as_process_step_card">
                        <span class="as_step_num">05</span>
                        <h5>Revisions</h5>
                        <p>Refine drawings and layout notes based on your lifestyle preferences.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="as_process_step_card">
                        <span class="as_step_num">06</span>
                        <h5>Handover</h5>
                        <p>Final annotated dossier delivered with post-consultation support.</p>
                    </div>
                </div>
            </div>

            {{-- 5. BOTTOM CTA BANNER --}}
            <div class="row mt-5">
                <div class="col-12">
                    <div class="as_service_cta_banner text-center">
                        <h3>Need Bespoke Advisory for Your Home or Business?</h3>
                        <p>Speak directly with our senior Vedic Astro-Vastu consultants. We evaluate your floor plans and personal horoscopes to curate practical, non-destructive solutions.</p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('appoinment') }}" class="as_btn">Schedule Consultation</a>
                            @php $phone = \App\Models\Setting::where('key', 'support_mobile')->value('value') ?: '1234567890'; @endphp
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $phone) }}" target="_blank" class="as_btn as_btn_outline" style="border-color:#ffd56b; color:#ffd56b;">
                                <i class="fa-brands fa-whatsapp me-2"></i> WhatsApp Consultation
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

{{-- Interactive Filter Tabs Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterBtns = document.querySelectorAll('.as_filter_btn');
        const items = document.querySelectorAll('.as_service_item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                items.forEach(item => {
                    const category = item.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endsection
