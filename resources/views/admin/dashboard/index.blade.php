@extends('admin.layouts.app')

<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->
@php
    try {
        $appName = \App\Models\Setting::where('key', 'app_name')->value('value');
    } catch (\Throwable $e) {
        $appName = config('app.name', 'Astrology');
    }
@endphp

@section('content')
    <!-- Start Content-->
    <div class="container-fluid">
        <!-- Page Title & Header -->
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Astrology &amp; Vastu Dashboard</h4>
                <p class="text-muted fs-13 mb-0">Overview of client consultations, horoscope requests, and booking activity.</p>
            </div>

            <div class="text-end mt-2 mt-sm-0">
                <ol class="breadcrumb m-0 py-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="text-primary">
                            {{ $appName ?? config('app.name', 'Astrology') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Admin</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>

        <!-- Astrological Quick Alert / Status Pill -->
        <div class="alert alert-primary bg-primary-subtle border-primary-subtle text-primary d-flex align-items-center justify-content-between p-2 px-3 rounded-3 mb-3" role="alert">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary text-white rounded-pill px-2 py-1">
                    <i class="mdi mdi-star-shooting me-1"></i>Astro Portal
                </span>
                <span class="fs-13 fw-medium">
                    Today's Planetary Focus: <strong>Jupiter (Guru) in Kendra</strong> | Auspicious Vastu &amp; Kundli Consultation Hours Active
                </span>
            </div>
            <div class="d-none d-md-flex align-items-center gap-3 fs-13">
                <span><i class="mdi mdi-calendar-check text-primary me-1"></i>{{ date('d M Y') }}</span>
                <span class="badge bg-success-subtle text-success">All Services Live</span>
            </div>
        </div>

        <!-- Start Main Widgets (5 Metric Cards) -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-5 g-3">
            <!-- Widget 1: Total Clients -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="widget-first">
                            <div class="d-flex align-items-center mb-2">
                                <p class="mb-0 text-dark fs-16 fw-medium">Total Clients</p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="mb-0 fs-24 text-dark me-4">1,280</h3>
                                <div id="total_sales" class="apex-charts"></div>
                            </div>

                            <div class="d-flex align-items-center">
                                <span class="text-success fs-14 me-2">14.8%<i class="mdi mdi-menu-up fs-16 ms-1"></i></span>
                                <p class="text-muted fs-13 mb-0">Since last month</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget 2: Total Consultations -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="widget-first">
                            <div class="d-flex align-items-center mb-2">
                                <p class="mb-0 text-dark fs-16 fw-medium">Consultations</p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="mb-0 fs-24 text-dark me-4">642</h3>
                                <div id="total_orders" class="apex-charts"></div>
                            </div>

                            <div class="d-flex align-items-center">
                                <span class="text-success fs-14 me-2">9.3%<i class="mdi mdi-menu-up fs-16 ms-1"></i></span>
                                <p class="text-muted fs-13 mb-0">Completed sessions</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget 3: Kundli & Reports Generated -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="widget-first">
                            <div class="d-flex align-items-center mb-2">
                                <p class="mb-0 text-dark fs-16 fw-medium">Kundli &amp; Reports</p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="mb-0 fs-24 text-dark me-4">1,895</h3>
                                <div id="new_customers" class="apex-charts"></div>
                            </div>

                            <div class="d-flex align-items-center">
                                <span class="text-success fs-14 me-2">22.4%<i class="mdi mdi-menu-up fs-16 ms-1"></i></span>
                                <p class="text-muted fs-13 mb-0">Horoscopes delivered</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget 4: Upcoming Appointments -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="widget-first">
                            <div class="d-flex align-items-center mb-2">
                                <p class="mb-0 text-dark fs-16 fw-medium">Upcoming Slots</p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="mb-0 fs-24 text-dark me-4">28</h3>
                                <div id="total_income" class="apex-charts"></div>
                            </div>

                            <div class="d-flex align-items-center">
                                <span class="text-warning fs-14 me-2">6 Today<i class="mdi mdi-clock-outline fs-14 ms-1"></i></span>
                                <p class="text-muted fs-13 mb-0">Scheduled bookings</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget 5: Consultation Revenue -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="widget-first">
                            <div class="d-flex align-items-center mb-2">
                                <p class="mb-0 text-dark fs-16 fw-medium">Total Revenue</p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="mb-0 fs-24 text-dark me-4">₹3,48,500</h3>
                                <div id="total_returns" class="apex-charts"></div>
                            </div>

                            <div class="d-flex align-items-center">
                                <span class="text-success fs-14 me-2">18.5%<i class="mdi mdi-menu-up fs-16 ms-1"></i></span>
                                <p class="text-muted fs-13 mb-0">Since last month</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Main Widgets -->

        <!-- Start Charts Row -->
        <div class="row mt-3">
            <!-- Popular Astrology Services (Donut Chart) -->
            <div class="col-md-12 col-xl-4">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">Popular Astro Services</h5>
                        <span class="badge bg-primary-subtle text-primary">All Time</span>
                    </div>

                    <div class="card-body">
                        <div id="categories_chart" class="apex-charts"></div>

                        <div class="device-view text-center">
                            <p class="text-uppercase mb-1 fw-medium text-muted">Total Consultations</p>
                            <h3 class="mb-0 text-dark fw-semibold">1,240</h3>
                        </div>

                        <div class="row mt-4">
                            <div class="col">
                                <div class="d-flex justify-content-between align-items-center p-1 border-bottom">
                                    <div>
                                        <i class="mdi mdi-circle fs-12 align-middle me-1 text-primary"></i>
                                        <span class="align-middle fw-semibold">Vedic Astrology &amp; Horoscope</span>
                                    </div>
                                    <span class="fw-medium text-muted">480 sessions (39%)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center p-1 border-bottom">
                                    <div>
                                        <i class="mdi mdi-circle fs-12 align-middle me-1 text-success"></i>
                                        <span class="align-middle fw-semibold">Vastu Shastra &amp; Energy Audit</span>
                                    </div>
                                    <span class="fw-medium text-muted">350 sessions (28%)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center p-1 border-bottom">
                                    <div>
                                        <i class="mdi mdi-circle fs-12 align-middle me-1" style="color: #963b68;"></i>
                                        <span class="align-middle fw-semibold">Kundli Milan (Matchmaking)</span>
                                    </div>
                                    <span class="fw-medium text-muted">260 sessions (21%)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center p-1">
                                    <div>
                                        <i class="mdi mdi-circle fs-12 align-middle me-1 text-info"></i>
                                        <span class="align-middle fw-semibold">Gemstone &amp; Numerology</span>
                                    </div>
                                    <span class="fw-medium text-muted">150 sessions (12%)</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Consultation Bookings Trend (Area Chart) -->
            <div class="col-md-12 col-xl-8">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">Consultation Bookings Trend</h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success">
                                <i class="mdi mdi-arrow-up me-1"></i>Yearly Growth +28%
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <div id="sales-overtime" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Charts Row -->

        <!-- Start Middle 3 Column Section -->
        <div class="row mt-3">

            <!-- Upcoming Appointments (Replaces Withdrawals) -->
            <div class="col-md-12 col-xxl-4 col-xl-12">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">Upcoming Consultations</h5>
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm bg-primary-subtle border fw-medium text-primary">
                            View All
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush list-group-no-gutters">
                            <!-- Consultation Item 1 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="mdi mdi-video-outline fs-18"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Vikram Singhania</h6>
                                            <span class="fs-13 text-muted">Residential Vastu Energy Audit</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold text-dark fs-14">₹5,500</div>
                                        <span class="badge bg-success-subtle text-success">Confirmed</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top border-light">
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>Today, 04:30 PM (60 min)</small>
                                    <small class="text-primary fw-medium">Video Call</small>
                                </div>
                            </li>

                            <!-- Consultation Item 2 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="mdi mdi-phone-outline fs-18"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Pooja Sharma</h6>
                                            <span class="fs-13 text-muted">Janam Kundli &amp; Dasha Analysis</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold text-dark fs-14">₹1,800</div>
                                        <span class="badge bg-warning-subtle text-warning">Pending</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top border-light">
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>Today, 06:00 PM (45 min)</small>
                                    <small class="text-warning fw-medium">Audio Call</small>
                                </div>
                            </li>

                            <!-- Consultation Item 3 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="mdi mdi-file-document-outline fs-18"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Amit &amp; Sneha Verma</h6>
                                            <span class="fs-13 text-muted">Kundli Milan &amp; Gun Matchmaking</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold text-dark fs-14">₹2,400</div>
                                        <span class="badge bg-info-subtle text-info">In Progress</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top border-light">
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>Tomorrow, 11:30 AM</small>
                                    <small class="text-info fw-medium">PDF + Call</small>
                                </div>
                            </li>

                            <!-- Consultation Item 4 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="mdi mdi-home-map-marker fs-18"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Rajesh Khandelwal</h6>
                                            <span class="fs-13 text-muted">Commercial Vastu Energy Audit</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold text-dark fs-14">₹12,000</div>
                                        <span class="badge bg-success-subtle text-success">Confirmed</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top border-light">
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>Tomorrow, 03:00 PM</small>
                                    <small class="text-success fw-medium">On-Site Visit</small>
                                </div>
                            </li>

                            <!-- Consultation Item 5 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="mdi mdi-video-outline fs-18"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Dr. Sunita Deshmukh</h6>
                                            <span class="fs-13 text-muted">Career &amp; Financial Astrology</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold text-dark fs-14">₹1,500</div>
                                        <span class="badge bg-success-subtle text-success">Confirmed</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top border-light">
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>14 Nov, 05:15 PM (30 min)</small>
                                    <small class="text-primary fw-medium">Video Call</small>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Recent Clients (Seekers) -->
            <div class="col-md-6 col-xxl-4 col-xl-6">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">Recent Clients</h5>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm bg-primary-subtle border fw-medium text-primary">
                            View All
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush list-group-no-gutters">
                            <!-- Client 1 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-sm bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center">
                                            <span class="fw-semibold text-primary">A</span>
                                        </div>
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Ananya Patel</h6>
                                            <span class="fs-13 text-muted d-block text-truncate" style="max-width: 170px;">
                                                ananya.patel@gmail.com
                                            </span>
                                            <small class="badge bg-light text-dark border px-1">Leo ♌ (Singh)</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success">Active</span>
                                        <small class="text-muted d-block mt-1">12 Nov 2026</small>
                                    </div>
                                </div>
                            </li>

                            <!-- Client 2 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-sm bg-success-subtle rounded-circle d-flex align-items-center justify-content-center">
                                            <span class="fw-semibold text-success">K</span>
                                        </div>
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Kavita Joshi</h6>
                                            <span class="fs-13 text-muted d-block text-truncate" style="max-width: 170px;">
                                                kavita.j@outlook.com
                                            </span>
                                            <small class="badge bg-light text-dark border px-1">Scorpio ♏ (Vrishchik)</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success">Active</span>
                                        <small class="text-muted d-block mt-1">11 Nov 2026</small>
                                    </div>
                                </div>
                            </li>

                            <!-- Client 3 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-sm bg-info-subtle rounded-circle d-flex align-items-center justify-content-center">
                                            <span class="fw-semibold text-info">R</span>
                                        </div>
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Rahul Mehra</h6>
                                            <span class="fs-13 text-muted d-block text-truncate" style="max-width: 170px;">
                                                rahul.mehra@gmail.com
                                            </span>
                                            <small class="badge bg-light text-dark border px-1">Aries ♈ (Mesh)</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success">Active</span>
                                        <small class="text-muted d-block mt-1">10 Nov 2026</small>
                                    </div>
                                </div>
                            </li>

                            <!-- Client 4 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-sm bg-warning-subtle rounded-circle d-flex align-items-center justify-content-center">
                                            <span class="fw-semibold text-warning">M</span>
                                        </div>
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Meera Nair</h6>
                                            <span class="fs-13 text-muted d-block text-truncate" style="max-width: 170px;">
                                                meera.nair@yahoo.com
                                            </span>
                                            <small class="badge bg-light text-dark border px-1">Taurus ♉ (Vrishabha)</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success">Active</span>
                                        <small class="text-muted d-block mt-1">09 Nov 2026</small>
                                    </div>
                                </div>
                            </li>

                            <!-- Client 5 -->
                            <li class="list-group-item p-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-sm bg-secondary-subtle rounded-circle d-flex align-items-center justify-content-center">
                                            <span class="fw-semibold text-secondary">D</span>
                                        </div>
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <h6 class="mb-0 text-dark fs-14 fw-semibold">Devendra Rathore</h6>
                                            <span class="fs-13 text-muted d-block text-truncate" style="max-width: 170px;">
                                                dev.rathore@gmail.com
                                            </span>
                                            <small class="badge bg-light text-dark border px-1">Sagittarius ♐ (Dhanu)</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success">Active</span>
                                        <small class="text-muted d-block mt-1">08 Nov 2026</small>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Consultation Performance & Revenue Stats -->
            <div class="col-md-6 col-xxl-4 col-xl-6">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">Consultation Performance</h5>

                        <div class="dropdown">
                            <button class="btn btn-sm bg-primary-subtle border dropdown-toggle fw-medium text-primary"
                                type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Weekly Stats <i class="mdi mdi-chevron-down ms-1 fs-14"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ route('admin.bookings.index') }}">All Bookings</a>
                                <a class="dropdown-item" href="{{ route('admin.transcations') }}">Payment Records</a>
                                <a class="dropdown-item" href="{{ route('admin.services.index') }}">Manage Services</a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body mt-0">
                        <div id="revenueCharts" class="apex-charts"></div>

                        <div class="row border border-dashed border-1 rounded-2 mt-3">
                            <div class="col col-xl-6">
                                <div class="p-2 border-end border-inline-end-dashed text-center">
                                    <h3 class="mb-0 fs-18 text-dark me-1">₹2,95,300</h3>
                                    <div class="d-flex align-items-center justify-content-center mt-2">
                                        <p class="mb-0 fs-13 text-muted me-1">Completed Fees</p>
                                        <i class="ti ti-arrow-up text-success"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col col-xl-6">
                                <div class="p-2 text-center">
                                    <h3 class="mb-0 fs-18 text-dark me-1">₹53,200</h3>
                                    <div class="d-flex align-items-center justify-content-center mt-2">
                                        <p class="mb-0 fs-13 text-muted me-1">Advance / In-Review</p>
                                        <i class="ti ti-clock text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- End Middle 3 Column Section -->

        <!-- Start Bottom Row: Recent Consultations & Booking Records Table -->
        <div class="row mt-3">
            <div class="col-xl-12">
                <div class="card overflow-hidden">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title text-dark mb-1">Recent Astrology Consultations &amp; Booking Records</h5>
                            <p class="text-muted fs-13 mb-0">Latest booked astrology sessions, Vastu audits, and horoscope requests.</p>
                        </div>
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-primary">
                            <i class="mdi mdi-clipboard-text-outline me-1"></i>View All Bookings
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive table-centered mt-0">
                            <table class="table table-centered table-nowrap table-hover table-stock mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="ps-3">Client Details</th>
                                        <th scope="col">Service / Category</th>
                                        <th scope="col">Mode of Consultation</th>
                                        <th scope="col">Appointment Slot</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Record 1 -->
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <span class="fw-semibold">AM</span>
                                                </div>
                                                <div>
                                                    <h5 class="text-dark fw-semibold fs-14 mb-0">Aryan Malhotra</h5>
                                                    <p class="text-muted fw-normal fs-13 mb-0">aryan.malhotra@gmail.com</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h5 class="text-dark fw-medium fs-14 mb-0">Comprehensive Vedic Horoscope &amp; Dasha</h5>
                                                <span class="badge bg-primary-subtle text-primary fs-11">Vedic Astrology</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="mdi mdi-video-outline me-1 text-primary"></i>Video Call (45m)
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="text-dark fw-medium fs-14 mb-0 d-block">14 Nov 2026</span>
                                                <small class="text-muted">04:00 PM</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-semibold fs-14">₹2,499</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">
                                                Confirmed
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye-outline me-1"></i>Details
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Record 2 -->
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <span class="fw-semibold">PS</span>
                                                </div>
                                                <div>
                                                    <h5 class="text-dark fw-semibold fs-14 mb-0">Priyanka Sengupta</h5>
                                                    <p class="text-muted fw-normal fs-13 mb-0">priyanka.s@gmail.com</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h5 class="text-dark fw-medium fs-14 mb-0">Kundli Milan &amp; Gun Milan (Matchmaking)</h5>
                                                <span class="badge bg-warning-subtle text-warning fs-11">Matchmaking</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="mdi mdi-file-document-outline me-1 text-info"></i>Detailed PDF + Call
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="text-dark fw-medium fs-14 mb-0 d-block">14 Nov 2026</span>
                                                <small class="text-muted">06:15 PM</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-semibold fs-14">₹1,800</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info-subtle text-info px-3 py-1 rounded-pill">
                                                Completed
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye-outline me-1"></i>Details
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Record 3 -->
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <span class="fw-semibold">HS</span>
                                                </div>
                                                <div>
                                                    <h5 class="text-dark fw-semibold fs-14 mb-0">Harshvardhan Singhal</h5>
                                                    <p class="text-muted fw-normal fs-13 mb-0">h.singhal@yahoo.com</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h5 class="text-dark fw-medium fs-14 mb-0">Commercial Office Vastu Energy Correction</h5>
                                                <span class="badge bg-success-subtle text-success fs-11">Vastu Shastra</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="mdi mdi-home-map-marker me-1 text-success"></i>On-Site Visit
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="text-dark fw-medium fs-14 mb-0 d-block">15 Nov 2026</span>
                                                <small class="text-muted">11:30 AM</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-semibold fs-14">₹11,000</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">
                                                Confirmed
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye-outline me-1"></i>Details
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Record 4 -->
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <span class="fw-semibold">SD</span>
                                                </div>
                                                <div>
                                                    <h5 class="text-dark fw-semibold fs-14 mb-0">Dr. Sunita Deshmukh</h5>
                                                    <p class="text-muted fw-normal fs-13 mb-0">sunita.doc@gmail.com</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h5 class="text-dark fw-medium fs-14 mb-0">Career Transition &amp; Planetary Timing (Mahadasha)</h5>
                                                <span class="badge bg-primary-subtle text-primary fs-11">Career Astrology</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="mdi mdi-phone-outline me-1 text-warning"></i>Audio Call (30m)
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="text-dark fw-medium fs-14 mb-0 d-block">15 Nov 2026</span>
                                                <small class="text-muted">02:00 PM</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-semibold fs-14">₹1,500</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning-subtle text-warning px-3 py-1 rounded-pill">
                                                Pending
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye-outline me-1"></i>Details
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Record 5 -->
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <span class="fw-semibold">RK</span>
                                                </div>
                                                <div>
                                                    <h5 class="text-dark fw-semibold fs-14 mb-0">Rohan &amp; Neha Kapoor</h5>
                                                    <p class="text-muted fw-normal fs-13 mb-0">rohan.kapoor@outlook.com</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h5 class="text-dark fw-medium fs-14 mb-0">New Villa Vastu Planning &amp; Interior Energy</h5>
                                                <span class="badge bg-success-subtle text-success fs-11">Vastu Interior</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="mdi mdi-video-outline me-1 text-primary"></i>Video Consultation
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="text-dark fw-medium fs-14 mb-0 d-block">16 Nov 2026</span>
                                                <small class="text-muted">05:00 PM</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-semibold fs-14">₹6,500</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">
                                                Confirmed
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye-outline me-1"></i>Details
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Record 6 -->
                                    <tr>
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <span class="fw-semibold">AV</span>
                                                </div>
                                                <div>
                                                    <h5 class="text-dark fw-semibold fs-14 mb-0">Aditya Vardhan</h5>
                                                    <p class="text-muted fw-normal fs-13 mb-0">aditya.v@gmail.com</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h5 class="text-dark fw-medium fs-14 mb-0">Birth Chart Gemstone &amp; Rudraksha Remedy</h5>
                                                <span class="badge bg-danger-subtle text-danger fs-11">Remedial Astro</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="mdi mdi-certificate-outline me-1 text-danger"></i>Certified Report
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="text-dark fw-medium fs-14 mb-0 d-block">16 Nov 2026</span>
                                                <small class="text-muted">07:30 PM</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-semibold fs-14">₹999</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info-subtle text-info px-3 py-1 rounded-pill">
                                                Completed
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-eye-outline me-1"></i>Details
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- End Bottom Row -->

    </div>
    <!-- container-fluid -->
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Semi-Donut Chart: Popular Astro Services
            const categoryEl = document.querySelector('#categories_chart');
            if (categoryEl) {
                categoryEl.innerHTML = '';
                const categoryOptions = {
                    series: [480, 350, 260, 150],
                    labels: ['Vedic Astrology', 'Vastu Consultancy', 'Kundli Milan', 'Gemstone & Numerology'],
                    chart: {
                        type: 'donut',
                        height: 385
                    },
                    plotOptions: {
                        pie: {
                            startAngle: -90,
                            endAngle: 90,
                            offsetY: 10,
                            donut: {
                                size: '70%'
                            }
                        }
                    },
                    stroke: {
                        borderRadius: 15,
                        width: 4,
                        colors: ['#fff']
                    },
                    dataLabels: {
                        enabled: false
                    },
                    grid: {
                        padding: {
                            bottom: -190
                        }
                    },
                    colors: ['#7168EE', '#46B277', '#963b68', '#01D4FF'],
                    legend: {
                        show: false
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            chart: {
                                height: 250
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '65%'
                                    }
                                }
                            },
                            grid: {
                                padding: {
                                    bottom: -90
                                }
                            }
                        }
                    }, {
                        breakpoint: 1440,
                        options: {
                            chart: {
                                height: 350
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '65%'
                                    }
                                }
                            },
                            grid: {
                                padding: {
                                    bottom: -170
                                }
                            }
                        }
                    }]
                };

                new ApexCharts(categoryEl, categoryOptions).render();
            }

            // Area Chart: Consultation Bookings Trend Over Time
            const salesEl = document.querySelector('#sales-overtime');
            if (salesEl) {
                salesEl.innerHTML = '';
                const salesOptions = {
                    series: [{
                        name: 'Consultations',
                        data: [45, 62, 58, 75, 90, 84, 110, 125, 98, 140, 165, 180]
                    }, {
                        name: 'Kundli Reports',
                        data: [80, 110, 95, 130, 160, 145, 190, 210, 175, 230, 270, 310]
                    }],
                    chart: {
                        type: 'area',
                        height: 290,
                        toolbar: {
                            show: false
                        }
                    },
                    colors: ['#7168EE', '#E77636'],
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.2,
                            stops: [0, 90, 100]
                        }
                    },
                    xaxis: {
                        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                colors: '#9aa0ac'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: '#9aa0ac'
                            }
                        }
                    },
                    tooltip: {
                        shared: true,
                        intersect: false,
                        theme: 'light'
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right'
                    },
                    grid: {
                        borderColor: '#f1f1f1',
                        strokeDashArray: 3
                    }
                };

                new ApexCharts(salesEl, salesOptions).render();
            }
        });
    </script>
@endpush
