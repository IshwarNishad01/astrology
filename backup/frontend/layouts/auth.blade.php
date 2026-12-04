<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    @php
        $appName = \App\Models\Setting::where('key', 'app_name')->value('value') ?? config('app.name');
        $favicon = \App\Models\Setting::where('key', 'favicon')->value('value');
        $pageTitle = trim($__env->yieldContent('title'));
    @endphp

    <title>{{ $pageTitle ? $pageTitle . ' | ' . $appName : $appName }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon"
        href="{{ $favicon ? asset('public/storage/' . $favicon) : asset('public/assets/images/favicon.png') }}">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('public/assets/css/bootstrap.css') }}">
    <link href="{{ asset('public/assets/css/font.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/js/plugin/slick/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/premium.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/custom-app.css') }}">
</head>

<body>
    <div class="as_loader">
        <img src="{{ asset('public/assets/images/loader.png') }}" alt="" class="img-responsive">
    </div>

    <div class="as_auth_wrapper">
        <a href="{{ route('home') }}" class="as_auth_back_btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Back to Website</span>
        </a>

        @yield('content')
    </div>

    <!-- javascript -->
    <script src="{{ asset('public/assets/js/jquery.js') }}"></script>
    <script src="{{ asset('public/assets/js/bootstrap.js') }}"></script>
    <script type="text/javascript" src="{{ asset('public/assets/js/plugin/slick/slick.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/custom.js') }}"></script>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: @json(session('success')),
                confirmButtonColor: '#ff7a00'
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
</body>

</html>

