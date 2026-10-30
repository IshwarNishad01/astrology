@extends('admin.layouts.app')

@section('title', 'Payment Settings')

@section('content')

<div class="container-fluid">

    <div class="py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">Payment Settings</h4>
            <p class="text-muted mb-0">Manage payment gateway configuration</p>
        </div>
    </div>

    <div class="card">

        <div class="card-header">
            <h5 class="card-title mb-0">Payment Settings</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.settings.payment.store') }}" method="POST">

                @csrf

                <div class="row">

                    <!-- Razorpay -->

                    <div class="col-12 mb-3">
                        <h5 class="text-primary border-bottom pb-2">
                            Razorpay
                        </h5>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Razorpay Key</label>

                        <input type="text"
                            name="razorpay_key"
                            class="form-control"
                            value="{{ $settings['razorpay_key'] ?? '' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Razorpay Secret</label>

                        <input type="password"
                            name="razorpay_secret"
                            class="form-control"
                            value="{{ $settings['razorpay_secret'] ?? '' }}">
                    </div>

                    <!-- Cashfree -->

                    {{-- <div class="col-12 mb-3 mt-2">
                        <h5 class="text-primary border-bottom pb-2">
                            Cashfree
                        </h5>
                    </div> --}}

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label">Cashfree App ID</label>

                        <input type="text"
                            name="cashfree_app_id"
                            class="form-control"
                            value="{{ $settings['cashfree_app_id'] ?? '' }}">
                    </div> --}}

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label">Cashfree Secret Key</label>

                        <input type="text"
                            name="cashfree_secret"
                            class="form-control"
                            value="{{ $settings['cashfree_secret'] ?? '' }}">
                    </div> --}}

                    <!-- PhonePe -->
{{-- 
                    <div class="col-12 mb-3 mt-2">
                        <h5 class="text-primary border-bottom pb-2">
                            PhonePe
                        </h5>
                    </div> --}}

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label">Merchant ID</label>

                        <input type="text"
                            name="phonepe_merchant_id"
                            class="form-control"
                            value="{{ $settings['phonepe_merchant_id'] ?? '' }}">
                    </div> --}}

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label">Salt Key</label>

                        <input type="text"
                            name="phonepe_salt_key"
                            class="form-control"
                            value="{{ $settings['phonepe_salt_key'] ?? '' }}">
                    </div> --}}

                    <!-- UPI -->

                    {{-- <div class="col-12 mb-3 mt-2">
                        <h5 class="text-primary border-bottom pb-2">
                            UPI
                        </h5>
                    </div> --}}

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label">UPI ID</label>

                        <input type="text"
                            name="upi_id"
                            class="form-control"
                            value="{{ $settings['upi_id'] ?? '' }}">
                    </div> --}}

                </div>

                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="mdi mdi-content-save"></i>
                        Save Changes
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection