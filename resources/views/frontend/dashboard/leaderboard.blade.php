@extends('frontend.layouts.app')

@section('content')
    <div class="dashboard-section py-5">
        <div class="container-fluid">
            <div class="row">

                {{-- Sidebar --}}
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

                    <div class="d-none d-lg-block">
                        @include('frontend.dashboard.sidebar')
                    </div>
                </div>

                {{-- Content --}}
                <div class="col-lg-9 col-xl-10">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">

                            {{-- Header --}}
                            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                                <div>
                                    <h3 class="fw-bold mb-2">My Orders</h3>
                                    <p class="text-muted mb-0">View all your consultation bookings, gemstone orders, and report purchases.</p>
                                </div>
                                <div class="mt-3 mt-sm-0">
                                    <span class="badge bg-primary px-3 py-2 fs-6 rounded-pill">
                                        Total Orders: 3
                                    </span>
                                </div>
                            </div>

                            <hr class="text-muted opacity-25 mb-4">

                            {{-- Orders Table --}}
                            <div class="table-responsive">
                                <table class="table table-hover align-middle custom-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col" class="py-3 px-4">Order ID</th>
                                            <th scope="col" class="py-3">Item / Service</th>
                                            <th scope="col" class="py-3">Category</th>
                                            <th scope="col" class="py-3">Date</th>
                                            <th scope="col" class="py-3">Amount</th>
                                            <th scope="col" class="py-3">Status</th>
                                            <th scope="col" class="py-3 text-end px-4">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Order 1 -->
                                        <tr>
                                            <td class="px-4 fw-bold text-primary font-monospace">#ORD-9021</td>
                                            <td>
                                                <h6 class="mb-0 fw-bold text-dark">Comprehensive Vedic Horoscope &amp; Dasha</h6>
                                                <small class="text-muted">Video Consultation (45m)</small>
                                            </td>
                                            <td><span class="badge bg-primary-subtle text-primary">Consultation</span></td>
                                            <td class="text-muted">12 Nov 2026</td>
                                            <td class="fw-bold text-dark">₹2,499.00</td>
                                            <td><span class="badge bg-success">Confirmed</span></td>
                                            <td class="text-end px-4">
                                                <button type="button" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa-solid fa-receipt me-1"></i> Receipt
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Order 2 -->
                                        <tr>
                                            <td class="px-4 fw-bold text-primary font-monospace">#ORD-8940</td>
                                            <td>
                                                <h6 class="mb-0 fw-bold text-dark">Certified 5-Mukhi Rudraksha Mala</h6>
                                                <small class="text-muted">Energized Spiritual Product</small>
                                            </td>
                                            <td><span class="badge bg-success-subtle text-success">Store Product</span></td>
                                            <td class="text-muted">28 Oct 2026</td>
                                            <td class="fw-bold text-dark">₹1,250.00</td>
                                            <td><span class="badge bg-info">Delivered</span></td>
                                            <td class="text-end px-4">
                                                <button type="button" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa-solid fa-receipt me-1"></i> Receipt
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Order 3 -->
                                        <tr>
                                            <td class="px-4 fw-bold text-primary font-monospace">#ORD-8812</td>
                                            <td>
                                                <h6 class="mb-0 fw-bold text-dark">Janam Kundli Milan &amp; Gun Milan</h6>
                                                <small class="text-muted">Detailed Kundli PDF</small>
                                            </td>
                                            <td><span class="badge bg-warning-subtle text-warning">PDF Report</span></td>
                                            <td class="text-muted">15 Oct 2026</td>
                                            <td class="fw-bold text-dark">₹999.00</td>
                                            <td><span class="badge bg-info">Delivered</span></td>
                                            <td class="text-end px-4">
                                                <button type="button" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa-solid fa-receipt me-1"></i> Receipt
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
        </div>
    </div>

    {{-- Mobile Sidebar --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="dashboardSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Menu</h5>
            <button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            @include('frontend.dashboard.sidebar')
        </div>
    </div>
@endsection
