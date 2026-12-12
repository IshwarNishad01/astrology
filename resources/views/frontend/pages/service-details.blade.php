@extends('frontend.layouts.app')

@section('title', $service['title'] . ' | Consultation & Details')

@section('content')
<div class="as_main_wrapper as_service_page as_service_single_page">

    {{-- Breadcrumb Banner (Theme Standard) --}}
    <section class="as_breadcrum_wrapper as_reveal">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1>{{ $service['title'] }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('service') }}">Services</a></li>
                        <li>{{ $service['title'] }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Service Details Section --}}
    <section class="as_service_wrapper as_padderTop80 as_padderBottom80 as_reveal">
        <div class="container">
            <div class="row">

                {{-- Left Sidebar: Theme Widgets & Navigation --}}
                <div class="col-lg-4 col-md-5 col-sm-12">
                    <div class="as_shop_sidebar">

                        {{-- Widget 1: Main Packages & Additional Services Navigation --}}
                        <div class="as_widget as_category_widget" style="background: #ffffff; border: 1px solid #e7e7e7; border-radius: 10px; padding: 25px 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 30px;">
                            <h3 class="as_widget_title" style="margin-bottom: 12px; font-size: 19px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">
                                Service Packages
                            </h3>
                            <ul style="margin-bottom: 20px;">
                                @foreach(['vastu-review', 'vastu-interior', 'complete-astro-vastu'] as $pSlug)
                                    @if(isset($allServices[$pSlug]))
                                        @php $pItem = $allServices[$pSlug]; @endphp
                                        <li class="{{ $slug === $pSlug ? 'active' : '' }}" style="padding: 10px 0; border-top: 1px solid #f2f2f2;">
                                            <a href="{{ route('service.details', ['slug' => $pSlug]) }}" style="{{ $slug === $pSlug ? 'color: var(--secondary-color, #ff7010); font-weight: 700;' : 'color: var(--dark-color1);' }} display: flex; justify-content: space-between; align-items: center;">
                                                <span>{{ sprintf('%02d', $pItem['id']) }}. {{ $pItem['title'] }}</span>
                                                <small style="color: #ff7010; font-weight: 600; font-size: 12px;">{{ $pItem['price'] }}</small>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>

                            <h3 class="as_widget_title" style="margin-bottom: 12px; font-size: 19px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">
                                Additional Services
                            </h3>
                            <ul>
                                @foreach(['astrology-consultation', 'astrology-report', 'followup-consultation', 'onsite-vastu-visit', 'commercial-vastu'] as $aSlug)
                                    @if(isset($allServices[$aSlug]))
                                        @php $aItem = $allServices[$aSlug]; @endphp
                                        <li class="{{ $slug === $aSlug ? 'active' : '' }}" style="padding: 10px 0; border-top: 1px solid #f2f2f2;">
                                            <a href="{{ route('service.details', ['slug' => $aSlug]) }}" style="{{ $slug === $aSlug ? 'color: var(--secondary-color, #ff7010); font-weight: 700;' : 'color: var(--dark-color1);' }} display: flex; justify-content: space-between; align-items: center;">
                                                <span>{{ sprintf('%02d', $aItem['id']) }}. {{ $aItem['title'] }}</span>
                                                <small style="color: #ff7010; font-weight: 600; font-size: 12px;">{{ $aItem['price'] }}</small>
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>

                        {{-- Widget 2: Package Summary Specs --}}
                        <div class="as_widget as_workinghours_widget" style="background: #ffffff; border: 1px solid #e7e7e7; border-radius: 10px; padding: 25px 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 30px;">
                            <h3 class="as_widget_title" style="margin-bottom: 15px; font-size: 19px;">Consultation Summary</h3>
                            <ul>
                                <li style="padding: 10px 0; border-top: 1px solid #f2f2f2;"><a href="javascript:;"><span>Investment</span> <strong style="color: var(--secondary-color, #ff7010);">{{ $service['price'] }}</strong></a></li>
                                <li style="padding: 10px 0; border-top: 1px solid #f2f2f2;"><a href="javascript:;"><span>Duration</span> <span>{{ $service['duration'] }}</span></a></li>
                                <li style="padding: 10px 0; border-top: 1px solid #f2f2f2;"><a href="javascript:;"><span>Mode</span> <span>{{ $service['mode'] }}</span></a></li>
                                <li style="padding: 10px 0; border-top: 1px solid #f2f2f2;"><a href="javascript:;"><span>Revisions</span> <span>{{ $service['revisions'] }}</span></a></li>
                            </ul>
                        </div>

                        {{-- Widget 3: FAQ Accordion --}}
                        @if(!empty($service['faqs']))
                        <div class="as_widget as_faq_widget" style="background: #ffffff; border: 1px solid #e7e7e7; border-radius: 10px; padding: 25px 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 30px;">
                            <h3 class="as_widget_title" style="margin-bottom: 15px; font-size: 19px;">Frequently Asked</h3>
                            <div class="accordion as_accordion" id="accordionServiceFaq">
                                @foreach($service['faqs'] as $idx => $faq)
                                    <div class="accordion-item" style="border: 1px solid #f0f0f0; margin-bottom: 8px; border-radius: 6px; overflow: hidden;">
                                        <h2 class="accordion-header" id="headingFaq{{ $idx }}">
                                            <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq{{ $idx }}" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}" style="font-size: 14px; padding: 12px 14px; font-weight: 600;">
                                                {{ $faq['q'] }}
                                            </button>
                                        </h2>
                                        <div id="collapseFaq{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#accordionServiceFaq">
                                            <div class="accordion-body" style="font-size: 13px; color: #555; padding: 12px 14px; line-height: 1.5; background: #fafafa;">
                                                {{ $faq['a'] }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- Widget 4: Need Instant Help / WhatsApp Hotline --}}
                        <div class="as_widget text-center" style="background: linear-gradient(135deg, #0d1e33 0%, #172c49 100%); border-radius: 10px; padding: 30px 20px; color: #ffffff; box-shadow: 0 8px 24px rgba(16, 33, 58, 0.15);">
                            <div style="width: 55px; height: 55px; border-radius: 50%; background: rgba(255,112,16,0.2); color: #ff7010; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 14px;">
                                <i class="fa-solid fa-headset"></i>
                            </div>
                            <h4 style="color: #ffffff; font-size: 19px; margin-bottom: 8px;">Need Instant Guidance?</h4>
                            <p style="color: #d0d7e2; font-size: 13.5px; line-height: 1.5; margin-bottom: 18px;">Connect directly with our senior Astro-Vastu advisor on WhatsApp for custom requirements.</p>
                            <a href="https://wa.me/919999999999?text={{ urlencode('Hello, I am interested in consultation for ' . $service['title']) }}" target="_blank" class="as_btn w-100" style="background: #25d366; border-color: #25d366; color: #ffffff;">
                                <i class="fa-brands fa-whatsapp me-2"></i> WhatsApp Us
                            </a>
                            <div class="mt-3">
                                <a href="tel:+919999999999" style="color: #f4aa36; text-decoration: none; font-size: 14px; font-weight: 600;">
                                    <i class="fa-solid fa-phone me-1"></i> +91 99999 99999
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Right Column: Main Service Detail Content --}}
                <div class="col-lg-8 col-md-7 col-sm-12">
                    <div class="as_service_single" style="background: #ffffff; border: 1px solid #e7e7e7; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">

                        {{-- Alert on successful contact submission --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="background: #eafaf1; color: #27ae60; border: 1px solid #27ae60; border-radius: 8px; padding: 12px 16px;">
                                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Service Hero Banner Image --}}
                        <div class="as_service_img mb-4" style="border-radius: 8px; overflow: hidden; height: 360px; border: 1px solid #e7e7e7;">
                            <img src="{{ custom_asset($service['image']) }}" alt="{{ $service['title'] }}" class="img-responsive" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>

                        {{-- Badge, Title, Tagline --}}
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge" style="background: rgba(255,112,16,0.12); color: var(--secondary-color, #ff7010); font-weight: 600; padding: 6px 14px; border-radius: 4px; font-size: 12px; letter-spacing: 0.5px;">{{ $service['badge'] }}</span>
                        </div>
                        <h2 style="font-size: 28px; font-weight: 700; color: var(--dark-color1); margin: 6px 0 10px;">{{ $service['title'] }}</h2>
                        <p style="font-size: 16px; color: var(--secondary-color, #ff7010); font-style: italic; margin-bottom: 18px; font-weight: 500;">
                            {{ $service['tagline'] }}
                        </p>

                        {{-- Price Highlight Box (Matching Theme Pricing Design) --}}
                        <div class="d-flex flex-wrap align-items-center justify-content-between p-3 mb-4" style="background: #fffcf5; border: 1.5px solid rgba(255,112,16,0.3); border-radius: 8px;">
                            <div>
                                <span style="font-size: 12px; color: #797979; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; display: block;">Investment / Fee</span>
                                <strong style="font-size: 26px; font-weight: 700; color: var(--dark-color1);">{{ $service['price'] }}</strong>
                                <small style="display: block; font-size: 12px; color: #797979;">{{ $service['price_note'] }}</small>
                            </div>
                            <div class="d-flex gap-2 mt-2 mt-sm-0">
                                <a href="{{ route('appoinment') }}" class="as_btn">Book Slot</a>
                                <a href="https://wa.me/919999999999?text={{ urlencode('Hello, I want to book consultation for ' . $service['title']) }}" target="_blank" class="as_btn" style="background: #25d366; border-color: #25d366; color: #fff;">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>

                        {{-- Overview & Description --}}
                        <h4 class="as_subheading" style="margin-top: 25px; margin-bottom: 12px; font-size: 20px;">Overview</h4>
                        <p style="font-size: 15.5px; line-height: 1.7; color: #333; margin-bottom: 14px;">
                            {{ $service['short_desc'] }}
                        </p>
                        <p style="font-size: 14.5px; line-height: 1.7; color: #555; margin-bottom: 25px;">
                            {{ $service['overview'] }}
                        </p>

                        {{-- What's Included / Deliverables (Checklist Styled Like Pricing Cards) --}}
                        <h4 class="as_subheading" style="margin-top: 30px; margin-bottom: 15px; font-size: 20px;">What's Included in This Package</h4>
                        <ul style="list-style: none; padding: 0; margin-bottom: 30px;">
                            @foreach($service['deliverables'] as $item)
                                <li style="padding: 10px 0; border-bottom: 1px solid #f0f0f0; display: flex; align-items: flex-start; gap: 12px; font-size: 14.5px; color: #333;">
                                    <i class="fa-solid fa-circle-check" style="color: var(--secondary-color, #ff7010); margin-top: 3px; font-size: 15px; flex-shrink: 0;"></i>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        {{-- Who Is This For? Callout Box --}}
                        @if(!empty($service['ideal_for']))
                        <div class="mb-4 p-3" style="background: #faf8f2; border-left: 4px solid var(--secondary-color, #ff7010); border-radius: 4px;">
                            <h5 style="color: var(--dark-color1); font-weight: 600; margin-bottom: 6px; font-size: 16px;">Who Is This Consultation For?</h5>
                            <p style="margin: 0; font-size: 14px; color: #555; line-height: 1.6;">{{ $service['ideal_for'] }}</p>
                        </div>
                        @endif

                        {{-- Consultation Process Cards (Matching Process Steps from Services Page) --}}
                        @if(!empty($service['process']))
                        <h4 class="as_subheading" style="margin-top: 35px; margin-bottom: 18px; font-size: 20px;">Consultation Pathway</h4>
                        <div class="row g-3 mb-4">
                            @foreach($service['process'] as $step)
                                <div class="col-md-6 mb-3">
                                    <div class="as_process_step_card" style="text-align: left; padding: 20px; height: 100%;">
                                        <h5 style="color: var(--secondary-color, #ff7010); margin-bottom: 6px; font-size: 15px; font-weight: 600;">{{ $step['step'] }}</h5>
                                        <p style="margin: 0; font-size: 13px; color: #666; line-height: 1.5;">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @endif

                        {{-- Booking & Inquiry Form (Theme as_bookingform) --}}
                        <div class="as_bookingform as_padderTop30" style="border-top: 1px solid #e7e7e7; margin-top: 30px;">
                            <h1 class="as_heading" style="font-size: 22px; margin-bottom: 20px;">Book Consultation or Send Direct Inquiry</h1>

                            {{-- Direct CTAs Row --}}
                            <div class="row mb-4">
                                <div class="col-sm-6 mb-2">
                                    <a href="{{ route('appoinment') }}" class="as_btn w-100 text-center">
                                        <i class="fa-regular fa-calendar-check me-2"></i> Book Calendar Slot
                                    </a>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <a href="https://wa.me/919999999999?text={{ urlencode('Hello, I want to book consultation for ' . $service['title']) }}" target="_blank" class="as_btn w-100 text-center" style="background: #25d366; border-color: #25d366; color: #fff;">
                                        <i class="fa-brands fa-whatsapp me-2"></i> WhatsApp Consultation
                                    </a>
                                </div>
                            </div>

                            {{-- In-Page Direct Inquiry Form --}}
                            <div class="as_comment_form p-4" style="background: #fbfbfb; border: 1px solid #e7e7e7; border-radius: 8px;">
                                <h4 class="as_subheading mb-3" style="font-size: 17px; margin: 0 0 15px;">Send Inquiry for {{ $service['title'] }}</h4>
                                <form action="{{ route('contact.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="service" value="{{ $service['title'] }}">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <input type="text" name="name" class="form-control" placeholder="Your Full Name" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 mb-3">
                                            <div class="form-group mb-0" data-phone-group style="display:flex;gap:8px;">
                                                <select data-phone-code class="form-control" style="width:120px;flex:0 0 120px;">
                                                    <option value="+91">+91 (IN)</option>
                                                </select>
                                                <input type="tel" data-phone-number class="form-control" style="flex:1;" placeholder="Phone / WhatsApp Number" required>
                                                <input type="hidden" name="phone">
                                            </div>
                                            <script src="{{ custom_asset('js/phone-code.js') }}" defer></script>
                                        </div>
                                        <div class="col-lg-6 col-md-6 mb-3">
                                            <div class="form-group mb-0">
                                                <input type="text" name="subject" class="form-control" value="Inquiry for {{ $service['title'] }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-3">
                                            <div class="form-group mb-0">
                                                <textarea name="message" class="form-control" rows="3" placeholder="Describe your property details or consultation questions (area, city, family details)..." required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <button type="submit" class="as_btn">Submit Inquiry</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

</div>
@endsection
