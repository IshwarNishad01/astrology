@extends('frontend.layouts.app')
@section('content')
    <div class="dashboard-section py-5">
        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-3 col-xl-2 mb-4">

                    <!-- Mobile 3-Dots Button -->
                    <button class="dashboard-menu-btn d-inline-flex d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#dashboardSidebar" aria-controls="dashboardSidebar" aria-label="Dashboard Menu">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="5" cy="12" r="2.2" fill="#d6b46d" />
                            <circle cx="12" cy="12" r="2.2" fill="#d6b46d" />
                            <circle cx="19" cy="12" r="2.2" fill="#d6b46d" />
                        </svg>
                        <span>Menu</span>
                    </button>

                    <!-- Desktop Sidebar -->
                    <div class="d-none d-lg-block">

                        @include('frontend.dashboard.sidebar')

                    </div>

                </div>
                <!-- Content -->
                <div class="col-lg-9 col-xl-10">

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">

                            <h3 class="fw-bold mb-2">
                                Welcome, {{ auth()->user()->name }} 👋
                            </h3>

                            <p class="text-muted mb-4">
                                Dashboard Overview
                            </p>

                            <div class="row g-4">

                                <div class="col-md-6 col-xl-3">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body">
                                            <h6>Total Bookings</h6>
                                            <h3>{{ $totalBookings ?? 2 }}</h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-xl-3">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body">
                                            <h6>Kundli Reports</h6>
                                            <h3>{{ $totalReports ?? 1 }}</h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-xl-3">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body">
                                            <h6>Wallet</h6>
                                            <h3>₹{{ number_format($walletBalance ?? 0, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-xl-3">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body">
                                            <h6>Orders</h6>
                                            <h3>{{ $totalOrders ?? 1 }}</h3>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- Mobile Dashboard Sidebar -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="dashboardSidebar">

        <div class="offcanvas-header">

            <h5>Menu</h5>

            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>

        </div>

        <div class="offcanvas-body">

            @include('frontend.dashboard.sidebar')

        </div>

    </div>
@endsection
