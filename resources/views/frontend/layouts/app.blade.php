<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    @php
        $appName = \App\Models\Setting::where('key', 'app_name')->value('value') ?? config('app.name');
        $seoTitle = \App\Models\Setting::where('key', 'meta_title')->value('value') ?? $appName;
        $seoDescription = \App\Models\Setting::where('key', 'meta_description')->value('value') ?? '';
        $favicon = \App\Models\Setting::where('key', 'favicon')->value('value');
        $supportMobile = \App\Models\Setting::where('key', 'support_mobile')->value('value') ?: '';
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle
            ? (str_contains($pageTitle, $appName) ? $pageTitle : $pageTitle . ' | ' . $appName)
            : $seoTitle;
    @endphp
    <!-- SITE TITLE -->
    <title>{{ $fullTitle }}</title>
    {{-- <title>Strategic Astro-Vastu Consulting | Global Vedic Astrology & Vastu</title> --}}
    <meta name="description" content="@yield('meta_description', $seoDescription)">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $appName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="@yield('meta_description', $seoDescription)">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="@yield('meta_description', $seoDescription)">

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "ProfessionalService",
        "name": "Veda Vastu Design Studio",
        "url": "{{ url('/') }}",
        "description": "Personalised spaces through the integration of Vedic Astrology, Vastu Shastra and contemporary Interior Design.",
        "areaServed": "Worldwide"
    }
    </script>

    <!-- Favicon -->
    @php
        $faviconUrl = $favicon ? custom_asset('storage/' . $favicon) : custom_asset('assets/images/favicon.png');
    @endphp
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">


    <!-- stylesheet -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ custom_asset('assets/css/bootstrap.css') }}">
    {{--
    <link href="{{ custom_asset('assets/css/font.css') }}" rel="stylesheet"> --}}
    <link rel="stylesheet" type="text/css" href="{{ custom_asset('assets/js/plugin/slick/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ custom_asset('assets/js/plugin/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ custom_asset('assets/js/plugin/airdatepicker/datepicker.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ custom_asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ custom_asset('assets/css/premium.css') }}">
    <link rel="stylesheet"
        href="{{ custom_asset('assets/css/custom-app.css') }}?v={{ file_exists(public_path('assets/css/custom-app.css')) ? filemtime(public_path('assets/css/custom-app.css')) : time() }}">
    <link rel="stylesheet"
        href="{{ custom_asset('assets/css/veda-studio.css') }}?v={{ file_exists(public_path('assets/css/veda-studio.css')) ? filemtime(public_path('assets/css/veda-studio.css')) : time() }}">

    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-KQRMVLG7"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
    </script>
</head>

<body>
    <div class="as_loader">
        <img src="{{ custom_asset('assets/images/loader.png') }}" alt="" class="img-responsive">
    </div>
    <div class="as_main_wrapper">

        @if (!isset($hideHeader) || !$hideHeader)
            @include('frontend.layouts.header')
        @endif

        @yield('content')

    </div>

    <!-- Mobile Nav Offcanvas -->
    @include('frontend.layouts.mobile-nav')

    @if (!isset($hideFooter) || !$hideFooter)
        @include('frontend.layouts.footer')
    @endif

    {{-- Floating Action Buttons (Right-side Circular Buttons: WhatsApp & Slide Up) --}}
    @php
        $cleanPhone = preg_replace('/[^0-9]/', '', $supportMobile);
        if (strlen($cleanPhone) === 10) {
            $waPhone = '91' . $cleanPhone;
        } else {
            $waPhone = $cleanPhone ?: '919999999999';
        }
    @endphp
    <div class="as_floating_actions" id="asFloatingActions">
        {{-- Slide Up / Scroll To Top Button --}}
        <button type="button" class="as_float_btn as_btn_scrolltop" id="asScrollTopBtn" title="Back to top"
            aria-label="Back to top">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="18 15 12 9 6 15"></polyline>
            </svg>
        </button>

        {{-- WhatsApp Chat Button --}}
        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello, I would like to consult about your Astrology & Vastu services.') }}"
            target="_blank" rel="noopener noreferrer" class="as_float_btn as_btn_whatsapp" title="Chat on WhatsApp"
            aria-label="Chat on WhatsApp">
            <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor">
                <path
                    d="M16.01 3C8.83 3 3 8.83 3 16.01c0 2.45.68 4.83 1.98 6.91L3 29l6.29-1.93A12.94 12.94 0 0 0 16.01 29c7.18 0 13.01-5.83 13.01-13.01C29.02 8.83 23.19 3 16.01 3zm0 23.75c-2.17 0-4.29-.62-6.12-1.78l-.44-.28-3.73 1.15 1.17-3.63-.29-.46A10.74 10.74 0 0 1 5.25 16c0-5.93 4.83-10.75 10.76-10.75 5.93 0 10.76 4.82 10.76 10.75 0 5.94-4.83 10.75-10.76 10.75zm5.9-8.08c-.32-.16-1.92-.95-2.22-1.06-.3-.11-.52-.16-.74.16-.22.32-.85 1.06-1.04 1.28-.19.22-.38.24-.7.08-.32-.16-1.37-.5-2.61-1.61-.96-.86-1.61-1.92-1.8-2.24-.19-.32-.02-.49.14-.65.14-.14.32-.38.48-.56.16-.19.22-.32.32-.54.11-.22.05-.41-.03-.56-.08-.16-.74-1.78-1.01-2.44-.27-.64-.54-.56-.74-.57h-.63c-.22 0-.57.08-.87.41-.3.32-1.14 1.11-1.14 2.71 0 1.6 1.17 3.15 1.33 3.37.16.22 2.3 3.51 5.57 4.92.78.34 1.39.54 1.86.69.78.25 1.49.21 2.05.13.63-.09 1.92-.78 2.19-1.54.27-.76.27-1.41.19-1.54-.08-.13-.3-.21-.63-.37z" />
            </svg>
        </a>
    </div>

    @include('frontend.layouts.scripts')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: @json(session('success')),
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: @json(session('error')),
                confirmButtonColor: '#d33'
            });
        </script>
    @endif
    <script>window.__USER_GEO = @json(session('geo'));</script>
    <script src="{{ custom_asset('js/geo-booking.js') }}"></script>
</body>

</html>