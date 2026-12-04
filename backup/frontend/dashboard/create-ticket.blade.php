@extends('frontend.layouts.app')

@section('title', 'Create Support Ticket')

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

                {{-- Main Content Form --}}
                <div class="col-lg-9 col-xl-10">

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 p-md-5">

                            {{-- Header with Back Link --}}
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-3 border-bottom">
                                <div>
                                    <h3 class="fw-bold mb-1">
                                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Create Support Ticket
                                    </h3>
                                    <p class="text-muted mb-0 small">
                                        Fill in the form below and our astrology experts will get back to you with a resolution.
                                    </p>
                                </div>
                                <div>
                                    <a href="{{ route('dashboard.support') }}" class="btn btn-outline-secondary rounded-pill px-3">
                                        <i class="fa-solid fa-arrow-left me-1"></i> Back to Tickets
                                    </a>
                                </div>
                            </div>

                            {{-- Validation Errors --}}
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            {{-- Form --}}
                            <form action="{{ route('dashboard.support.ticket.store') }}" method="POST">
                                @csrf

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Subject / Title <span class="text-danger">*</span></label>
                                        <input type="text" name="subject" class="form-control"
                                            value="{{ old('subject') }}" required
                                            placeholder="e.g. Appointment link not received, Report delay...">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Topic / Category <span class="text-danger">*</span></label>
                                        <select name="category" class="form-select" required>
                                            <option value="Consultation / Booking Issue" {{ old('category') == 'Consultation / Booking Issue' ? 'selected' : '' }}>Consultation / Booking Issue</option>
                                            <option value="Janam Kundli / Horoscope Report" {{ old('category') == 'Janam Kundli / Horoscope Report' ? 'selected' : '' }}>Janam Kundli / Horoscope Report</option>
                                            <option value="Vastu Consultation Guidance" {{ old('category') == 'Vastu Consultation Guidance' ? 'selected' : '' }}>Vastu Consultation Guidance</option>
                                            <option value="Gemstone / Order Delivery" {{ old('category') == 'Gemstone / Order Delivery' ? 'selected' : '' }}>Gemstone / Order Delivery</option>
                                            <option value="Payment or Billing Query" {{ old('category') == 'Payment or Billing Query' ? 'selected' : '' }}>Payment or Billing Query</option>
                                            <option value="General Inquiry" {{ old('category') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Priority Level</label>
                                        <select name="priority" class="form-select">
                                            <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium (Standard)</option>
                                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High (Urgent Consultation)</option>
                                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low (General Question)</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Registered Email</label>
                                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->email }}" disabled readonly>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Describe Your Issue in Detail <span class="text-danger">*</span></label>
                                        <textarea name="message" rows="6" class="form-control" required
                                            placeholder="Please describe your query in detail. If this is related to a booked consultation or gemstone product, please include relevant dates or order details..."></textarea>
                                    </div>

                                    <div class="col-12 mt-4 pt-2">
                                        <button type="submit" class="btn btn-warning px-5 py-2 text-white fw-bold rounded-pill shadow-sm">
                                            <i class="fa-solid fa-paper-plane me-2"></i> Submit Ticket
                                        </button>
                                        <a href="{{ route('dashboard.support') }}" class="btn btn-light rounded-pill px-4 ms-2">
                                            Cancel
                                        </a>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- Mobile Sidebar Offcanvas --}}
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

