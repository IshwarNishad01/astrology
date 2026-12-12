@extends('admin.layouts.app')

@section('title', 'General Settings')

@section('content')

    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-0">
                    General Settings
                </h4>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">General Settings</h5>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.settings.general.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">App Name</label>
                            <input type="text" name="app_name" class="form-control"
                                value="{{ old('app_name', $settings['app_name'] ?? config('app.name')) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Support Email</label>
                            <input type="email" name="support_email" class="form-control"
                                value="{{ old('support_email', $settings['support_email'] ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Support Mobile</label>
                            <input type="text" name="support_mobile" class="form-control"
                                value="{{ old('support_mobile', $settings['support_mobile'] ?? '') }}">
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Timezone</label>

                            <select class="form-select" name="timezone">
                                <option value="">Select Timezone</option>
                                <option value="Asia/Kolkata"
                                    {{ old('timezone', $settings['timezone'] ?? '') == 'Asia/Kolkata' ? 'selected' : '' }}>
                                    Asia/Kolkata
                                </option>
                                <option value="UTC"
                                    {{ old('timezone', $settings['timezone'] ?? '') == 'UTC' ? 'selected' : '' }}>
                                    UTC
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">App Logo</label>
                            <input type="file" name="logo" class="form-control">

                            @if (!empty($settings['logo']))
                                <img src="{{ custom_asset('storage/' . $settings['logo']) }}" class="mt-2 rounded" width="80">
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Dark Logo</label>
                            <input type="file" name="dark_logo" class="form-control">

                            @if (!empty($settings['dark_logo']))
                                <img src="{{ custom_asset('storage/' . $settings['dark_logo']) }}" class="mt-2 rounded"
                                    width="80">
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Favicon</label>
                            <input type="file" name="favicon" class="form-control">

                            @if (!empty($settings['favicon']))
                                <img src="{{ custom_asset('storage/' . $settings['favicon']) }}" class="mt-2 rounded"
                                    width="40">
                            @endif
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Enter business address">{{ old('address', $settings['address'] ?? '') }}</textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Copyright</label>
                            <input type="text" name="copyright" class="form-control"
                                value="{{ old('copyright', $settings['copyright'] ?? '') }}">
                        </div>

                    </div>

                    <button class="btn btn-primary">
                        Save Changes
                    </button>

                </form>

            </div>
        </div>

    </div>

@endsection
