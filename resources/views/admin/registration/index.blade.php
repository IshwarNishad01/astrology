@extends('admin.layouts.app')

@section('title', 'Consultation Bookings')

@php
    try {
        $appName = \App\Models\Setting::where('key', 'app_name')->value('value');
    } catch (\Throwable $e) {
        $appName = config('app.name', 'Astrology');
    }
@endphp

@section('content')
    <div class="container-fluid">

        <!-- Page Header & Breadcrumb -->
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column justify-content-between">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Consultation Bookings</h4>
                <p class="text-muted fs-13 mb-0">Manage client astrology appointments, Vastu audits, and horoscope consultation requests.</p>
            </div>

            <div class="text-end mt-2 mt-sm-0">
                <ol class="breadcrumb m-0 py-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="text-primary">
                            {{ $appName ?? 'Astrology' }}
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Admin</a></li>
                    <li class="breadcrumb-item active">Bookings</li>
                </ol>
            </div>
        </div>

        <!-- 4 Stat Summary Cards -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3 mb-3">
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted fs-13 mb-1">Total Bookings</p>
                                <h3 class="mb-0 fs-22 fw-semibold text-dark">142</h3>
                                <small class="text-success"><i class="mdi mdi-arrow-up me-1"></i>+12% this month</small>
                            </div>
                            <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center">
                                <iconify-icon icon="solar:calendar-date-bold-duotone" class="fs-24"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted fs-13 mb-1">Confirmed Sessions</p>
                                <h3 class="mb-0 fs-22 fw-semibold text-success">86</h3>
                                <small class="text-muted">Active &amp; scheduled slots</small>
                            </div>
                            <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center">
                                <iconify-icon icon="solar:check-circle-bold-duotone" class="fs-24"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted fs-13 mb-1">Pending Confirmation</p>
                                <h3 class="mb-0 fs-22 fw-semibold text-warning">38</h3>
                                <small class="text-warning"><i class="mdi mdi-clock-outline me-1"></i>Requires review</small>
                            </div>
                            <div class="avatar-sm bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center">
                                <iconify-icon icon="solar:hourglass-bold-duotone" class="fs-24"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted fs-13 mb-1">Completed Consultations</p>
                                <h3 class="mb-0 fs-22 fw-semibold text-info">18</h3>
                                <small class="text-muted">Delivered reports &amp; calls</small>
                            </div>
                            <div class="avatar-sm bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center">
                                <iconify-icon icon="solar:diploma-verified-bold-duotone" class="fs-24"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Bookings Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3">
                <div>
                    <h5 class="card-title text-dark mb-0">All Consultation Bookings</h5>
                    <small class="text-muted">Live search, sort, and manage all astrology appointments.</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i> Dashboard
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle datatable mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="100">Booking ID</th>
                                <th>Client Details</th>
                                <th>Service / Category</th>
                                <th>Consultation Mode</th>
                                <th>Scheduled Slot</th>
                                <th>Fee &amp; Payment</th>
                                <th>Status</th>
                                <th width="110" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Booking Row 1 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2041</span>
                                    <small class="d-block text-muted">12 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">AM</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Aryan Malhotra</strong>
                                            <small class="text-muted d-block">aryan.m@gmail.com</small>
                                            <small class="text-muted">+91 98201 44521</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Comprehensive Vedic Horoscope &amp; Dasha</span>
                                    <span class="badge bg-primary-subtle text-primary fs-11">Vedic Astrology</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-video-outline me-1 text-primary"></i>Video Call (45m)
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">14 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>04:00 PM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹2,499</strong>
                                    <span class="badge bg-success-subtle text-success fs-11">Paid (UPI)</span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success px-2 py-1">
                                        Confirmed
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2041) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 2 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2040</span>
                                    <small class="d-block text-muted">12 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">PS</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Priyanka Sengupta</strong>
                                            <small class="text-muted d-block">priyanka.s@gmail.com</small>
                                            <small class="text-muted">+91 97112 88390</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Kundli Milan &amp; Gun Milan (Matchmaking)</span>
                                    <span class="badge bg-warning-subtle text-warning fs-11">Matchmaking</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-file-document-outline me-1 text-info"></i>Detailed PDF + Call
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">14 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>06:15 PM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹1,800</strong>
                                    <span class="badge bg-success-subtle text-success fs-11">Paid (Card)</span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info px-2 py-1">
                                        Completed
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2040) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 3 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2039</span>
                                    <small class="d-block text-muted">11 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">HS</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Harshvardhan Singhal</strong>
                                            <small class="text-muted d-block">h.singhal@yahoo.com</small>
                                            <small class="text-muted">+91 98990 12345</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Commercial Office Vastu Energy Audit &amp; Correction</span>
                                    <span class="badge bg-success-subtle text-success fs-11">Vastu Shastra</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-home-map-marker me-1 text-success"></i>On-Site Visit
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">15 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>11:30 AM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹11,000</strong>
                                    <span class="badge bg-warning-subtle text-warning fs-11">Advance ₹5,000</span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success px-2 py-1">
                                        Confirmed
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2039) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 4 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2038</span>
                                    <small class="d-block text-muted">11 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">SD</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Dr. Sunita Deshmukh</strong>
                                            <small class="text-muted d-block">sunita.doc@gmail.com</small>
                                            <small class="text-muted">+91 94220 98765</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Career Transition &amp; Planetary Timing (Mahadasha)</span>
                                    <span class="badge bg-primary-subtle text-primary fs-11">Career Astrology</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-phone-outline me-1 text-warning"></i>Audio Call (30m)
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">15 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>02:00 PM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹1,500</strong>
                                    <span class="badge bg-danger-subtle text-danger fs-11">Unpaid</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning-subtle text-warning px-2 py-1">
                                        Pending
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2038) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 5 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2037</span>
                                    <small class="d-block text-muted">10 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">RK</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Rohan &amp; Neha Kapoor</strong>
                                            <small class="text-muted d-block">rohan.kapoor@outlook.com</small>
                                            <small class="text-muted">+91 98100 55432</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">New Villa Vastu Planning &amp; Interior Energy</span>
                                    <span class="badge bg-success-subtle text-success fs-11">Vastu Interior</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-video-outline me-1 text-primary"></i>Video Call (60m)
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">16 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>05:00 PM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹6,500</strong>
                                    <span class="badge bg-success-subtle text-success fs-11">Paid (NetBanking)</span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success px-2 py-1">
                                        Confirmed
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2037) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 6 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2036</span>
                                    <small class="d-block text-muted">10 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">AV</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Aditya Vardhan</strong>
                                            <small class="text-muted d-block">aditya.v@gmail.com</small>
                                            <small class="text-muted">+91 99887 66554</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Birth Chart Gemstone &amp; Rudraksha Remedy</span>
                                    <span class="badge bg-danger-subtle text-danger fs-11">Remedial Astro</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-certificate-outline me-1 text-danger"></i>Certified PDF
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">16 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>07:30 PM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹999</strong>
                                    <span class="badge bg-success-subtle text-success fs-11">Paid (UPI)</span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info px-2 py-1">
                                        Completed
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2036) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 7 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2035</span>
                                    <small class="d-block text-muted">09 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">KJ</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Kavita Joshi</strong>
                                            <small class="text-muted d-block">kavita.j@outlook.com</small>
                                            <small class="text-muted">+91 98234 11223</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Yearly Varshphal &amp; Planetary Transit Report</span>
                                    <span class="badge bg-primary-subtle text-primary fs-11">Vedic Astrology</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-video-outline me-1 text-primary"></i>Video Call (30m)
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">17 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>11:00 AM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹1,800</strong>
                                    <span class="badge bg-success-subtle text-success fs-11">Paid (UPI)</span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success px-2 py-1">
                                        Confirmed
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2035) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 8 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2034</span>
                                    <small class="d-block text-muted">09 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">RK</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Rajesh Khandelwal</strong>
                                            <small class="text-muted d-block">rajesh.k@yahoo.com</small>
                                            <small class="text-muted">+91 98111 22334</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Industrial Factory Vastu Audit &amp; Remedial Plan</span>
                                    <span class="badge bg-success-subtle text-success fs-11">Vastu Shastra</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-home-map-marker me-1 text-success"></i>On-Site Visit
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">18 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>10:00 AM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹15,000</strong>
                                    <span class="badge bg-success-subtle text-success fs-11">Paid (NEFT)</span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success px-2 py-1">
                                        Confirmed
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2034) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 9 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2033</span>
                                    <small class="d-block text-muted">08 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">MN</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Meera Nair</strong>
                                            <small class="text-muted d-block">meera.nair@yahoo.com</small>
                                            <small class="text-muted">+91 94470 55667</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Child Education &amp; Nakshatra Guidance</span>
                                    <span class="badge bg-primary-subtle text-primary fs-11">Vedic Astrology</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-phone-outline me-1 text-warning"></i>Audio Call (30m)
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">18 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>03:30 PM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹1,500</strong>
                                    <span class="badge bg-warning-subtle text-warning fs-11">Pending</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning-subtle text-warning px-2 py-1">
                                        Pending
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2033) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>

                            <!-- Booking Row 10 -->
                            <tr>
                                <td>
                                    <span class="fw-semibold text-primary">#BK-2032</span>
                                    <small class="d-block text-muted">08 Nov 2026</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <span class="fw-semibold">VS</span>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">Vikram Singhania</strong>
                                            <small class="text-muted d-block">vikram.s@corporatemail.com</small>
                                            <small class="text-muted">+91 98200 99887</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark d-block">Complete Astro-Vastu Synthesis Consultation</span>
                                    <span class="badge bg-primary-subtle text-primary fs-11">Astro-Vastu</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="mdi mdi-video-outline me-1 text-primary"></i>Video Call (60m)
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark fw-semibold d-block">19 Nov 2026</span>
                                    <small class="text-muted"><i class="mdi mdi-clock-outline me-1"></i>04:00 PM</small>
                                </td>
                                <td>
                                    <strong class="text-dark d-block">₹7,500</strong>
                                    <span class="badge bg-success-subtle text-success fs-11">Paid (Corporate)</span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success px-2 py-1">
                                        Confirmed
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.contest-registrations.show', 2032) }}" class="btn btn-sm btn-info" title="View Booking Details">
                                        <i class="mdi mdi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
