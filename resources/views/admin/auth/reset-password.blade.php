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
    <title>Reset Password | {{ $appName }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $appName }} admin password reset">
    <meta name="author" content="{{ $appName }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <link rel="shortcut icon"
        href="{{ $adminFavicon ? custom_asset('storage/' . $adminFavicon) : custom_asset('admin/assets/images/favicon.ico') }}">
    <link href="{{ custom_asset('admin/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style">
    <link href="{{ custom_asset('admin/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ custom_asset('admin/assets/js/head.js') }}"></script>

</head>

<body>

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
                                                    <a class="logo logo-light" href="{{ route('admin.login') }}">
                                                        <span class="logo-lg">
                                                            <img src="{{ $adminLogo ? custom_asset('storage/' . $adminLogo) : custom_asset('admin/assets/images/logo-light.png') }}"
                                                                alt="{{ $appName }}" height="24">
                                                        </span>
                                                    </a>
                                                    <a class="logo logo-dark" href="{{ route('admin.login') }}">
                                                        <span class="logo-lg">
                                                            <img src="{{ $adminDarkLogo ? custom_asset('storage/' . $adminDarkLogo) : custom_asset('admin/assets/images/logo-dark.png') }}"
                                                                alt="{{ $appName }}" height="24">
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="auth-title-section mb-4 text-center">
                                                <h3 class="text-primary fw-semibold mb-1">Set new password</h3>
                                                <p class="text-muted fs-14 mb-0">
                                                    Create a new password for your admin account.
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

                                            <div class="pt-0">
                                                <form action="{{ route('admin.password.update') }}" method="POST"
                                                    class="my-4">
                                                    @csrf

                                                    <div class="form-group mb-3">
                                                        <label class="form-label">New password</label>
                                                        <input class="form-control" type="password" name="password"
                                                            required placeholder="Enter new password">
                                                    </div>

                                                    <div class="form-group mb-3">
                                                        <label class="form-label">Confirm password</label>
                                                        <input class="form-control" type="password"
                                                            name="password_confirmation" required
                                                            placeholder="Confirm new password">
                                                    </div>

                                                    <div class="form-group mb-0 row">
                                                        <div class="col-12">
                                                            <div class="d-grid">
                                                                <button class="btn btn-primary" type="submit">
                                                                    Update Password
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>

                                                <div class="text-center text-muted">
                                                    <p class="mb-0">
                                                        Remembered password?
                                                        <a class="text-primary ms-2 fw-medium"
                                                            href="{{ route('admin.login') }}">
                                                            Back to Login
                                                        </a>
                                                    </p>
                                                </div>
                                            </div>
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

    <script src="{{ custom_asset('admin/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ custom_asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ custom_asset('admin/assets/libs/iconify-icon/iconify-icon.min.js') }}"></script>
    <script src="{{ custom_asset('admin/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ custom_asset('admin/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ custom_asset('admin/assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
    <script src="{{ custom_asset('admin/assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
    <script src="{{ custom_asset('admin/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ custom_asset('admin/assets/js/app.js') }}"></script>

</body>

</html>
