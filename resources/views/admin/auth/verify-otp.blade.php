<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    @php
        $appName = \App\Models\Setting::where('key', 'app_name')->value('value') ?? config('app.name');
        $adminLogo = \App\Models\Setting::where('key', 'logo')->value('value');
        $adminDarkLogo = \App\Models\Setting::where('key', 'dark_logo')->value('value');
        $adminFavicon = \App\Models\Setting::where('key', 'favicon')->value('value');
    @endphp
    <title>OTP Verification | {{ $appName }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $appName }} admin OTP verification">
    <meta name="author" content="{{ $appName }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- App favicon -->
    <link rel="shortcut icon"
        href="{{ $adminFavicon ? custom_asset('storage/' . $adminFavicon) : custom_asset('admin/assets/images/favicon.ico') }}">

    <!-- App css -->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style">

    <!-- Icons -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">

    <script src="assets/js/head.js"></script>

</head>

<body>

    <!-- Begin page -->
    <div class="account-page">
        <div class="container-fluid p-0">
            <div class="row align-items-center g-0 px-3 py-3 vh-100">

                <div class="col-xl-5">
                    <div class="row">
                        <div class="col-md-8 mx-auto">

                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-0 p-0 p-lg-3">
                                        <div class="mb-0 border-0 p-md-4 p-lg-0">
                                            <div class="mb-3 p-0 text-center">
                                                <div class="auth-brand">
                                                    <a class='logo logo-light' href='{{ route('admin.login') }}'>
                                                        <span class="logo-lg">
                                                            <img src="{{ $adminLogo ? custom_asset('storage/' . $adminLogo) : custom_asset('admin/assets/images/logo-light.png') }}"
                                                                alt="{{ $appName }}" height="24">
                                                        </span>
                                                    </a>
                                                    <a class='logo logo-dark' href='{{ route('admin.login') }}'>
                                                        <span class="logo-lg">
                                                            <img src="{{ $adminDarkLogo ? custom_asset('storage/' . $adminDarkLogo) : custom_asset('admin/assets/images/logo-dark.png') }}"
                                                                alt="{{ $appName }}" height="24">
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="auth-title-section text-center">
                                                <h3 class="text-primary fw-semibold mb-1">OTP Verification</h3>
                                                <p class="text-muted fs-14 mb-0">
                                                    Enter the 6-digit OTP sent to your registered email
                                                </p>
                                            </div>

                                            @if (session('success'))
                                                <div class="alert alert-success mt-3">
                                                    {{ session('success') }}
                                                </div>
                                            @endif

                                            @if (session('error'))
                                                <div class="alert alert-danger mt-3">
                                                    {{ session('error') }}
                                                </div>
                                            @endif

                                            @if ($errors->any())
                                                <div class="alert alert-danger mt-3">
                                                    <ul class="mb-0">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <div class="text-center my-4">
                                                <div class="maintenance-img">
                                                    <img src="{{ custom_asset('admin/assets/images/svg/confirmation-email.svg') }}"
                                                        height="180" alt="otp-image">
                                                </div>
                                            </div>

                                            <form action="{{ route('admin.password.verify.submit') }}" method="POST">
                                                @csrf

                                                <div class="mb-3">
                                                    <label class="form-label">OTP</label>
                                                    <input type="text" name="otp"
                                                        class="form-control text-center" maxlength="6"
                                                        placeholder="Enter 6 Digit OTP" required>
                                                </div>

                                                <button type="submit" class="btn btn-primary w-100">
                                                    Verify OTP
                                                </button>

                                                <div class="text-center mt-3">
                                                    <a href="{{ route('admin.password.request') }}">
                                                        Resend OTP
                                                    </a>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-7 d-none d-xl-inline-block">
                    <div class="account-page-bg rounded-4">
                        <div class="text-center">
                            <div class="auth-image">
                                <img src="{{ custom_asset('admin/assets/images/auth-images.svg') }}"
                                    class="mx-auto img-fluid" alt="images">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- END wrapper -->

    <!-- Vendor -->
    <script src="assets/libs/jquery/jquery.min.js"></script>

    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/iconify-icon/iconify-icon.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/node-waves/waves.min.js"></script>
    <script src="assets/libs/waypoints/lib/jquery.waypoints.min.js"></script>
    <script src="assets/libs/jquery.counterup/jquery.counterup.min.js"></script>
    <script src="assets/libs/feather-icons/feather.min.js"></script>

    <!-- App js-->
    <script src="assets/js/app.js"></script>

</body>

</html>
