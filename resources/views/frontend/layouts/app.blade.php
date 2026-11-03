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
        $seoKeywords = \App\Models\Setting::where('key', 'meta_keywords')->value('value') ?? '';
        $favicon = \App\Models\Setting::where('key', 'favicon')->value('value');
        $pageTitle = trim($__env->yieldContent('title'));
    @endphp
    <!-- SITE TITLE -->
    <title>{{ $pageTitle ? $pageTitle . ' | ' . $appName : $seoTitle }}</title>
    {{--    <title>Strategic Astro-Vastu Consulting | Global Vedic Astrology & Vastu</title> --}}
    <meta name="description" content="@yield('meta_description', $seoDescription)">
    <meta name="keywords" content="@yield('meta_keywords', $seoKeywords)">
    <meta name="robots" content="index,follow">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon"
        href="{{ $favicon ? asset('storage/' . $favicon) : asset('frontend/assets/img/favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">


    <!-- stylesheet -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link href="{{ asset('assets/css/font.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/js/plugin/slick/slick.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/js/plugin/select2/select2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/js/plugin/airdatepicker/datepicker.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/premium.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-app.css') }}">
    <!-- favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
</head>

<body>
    <div class="as_loader">
        <img src="{{ asset('assets/images/loader.png') }}" alt="" class="img-responsive">
    </div>
    <div class="as_main_wrapper">

        @if (!isset($hideHeader) || !$hideHeader)
            @include('frontend.layouts.header')
        @endif

        @yield('content')

    </div>

    <!-- Modal -->
    <div id="as_login" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Login</h4>
                </div>
                <div class="modal-body">
                    <div class="as_login_box active">
                        <form action="">
                            <div class="form-group">
                                <input type="text" name="" placeholder="Enter email" class="form-control"
                                    id="">
                            </div>
                            <div class="form-group">
                                <input type="text" name="" placeholder="Enter password here"
                                    class="form-control" id="">
                            </div>
                            <div class="form-group">
                                <div class="as_login_data">
                                    <label>Remember me
                                        <input type="checkbox" name="as_remember_me" value="">
                                        <span class="checkmark"></span>
                                    </label>
                                    <a href="#">Forgot password ?</a>
                                </div>
                            </div>
                            <div class="text-center">
                                <a href="javascript:;" class="as_btn">login</a>
                            </div>
                        </form>
                        <p class="text-center as_margin0 as_padderTop20">Create An Account ? <a href="javascript:;"
                                class="as_orange as_signup">SignUp</a></p>
                    </div>
                    <div class="as_signup_box">
                        <form action="">
                            <div class="form-group">
                                <input type="text" name="" placeholder="Enter name" class="form-control"
                                    id="">
                            </div>
                            <div class="form-group">
                                <input type="text" name="" placeholder="Enter email" class="form-control"
                                    id="">
                            </div>
                            <div class="form-group">
                                <input type="text" name="" placeholder="Enter password here"
                                    class="form-control" id="">
                            </div>
                            <div class="form-group">
                                <input type="text" name="" placeholder="Enter mobile number"
                                    class="form-control" id="">
                            </div>
                            <div class="form-group">
                                <select name="" class="form-control" id="">
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                            <div class="text-center">
                                <a href="javascript:;" class="as_btn">Sign Up</a>
                            </div>
                        </form>
                        <p class="text-center as_margin0 as_padderTop20">Have An Account ? <a href="javascript:;"
                                class="as_orange as_login">Login</a></p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @if (!isset($hideFooter) || !$hideFooter)
        @include('frontend.layouts.footer')
    @endif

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
</body>

</html>
