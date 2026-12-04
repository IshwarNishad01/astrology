@extends('frontend.layouts.app')

@section('title', 'Ticket Details - ' . $ticket->ticket_number)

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

                {{-- Main Content View --}}
                <div class="col-lg-9 col-xl-10">

                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4 p-md-5">

                            {{-- Header with Back Link & Status --}}
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-3 border-bottom">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h3 class="fw-bold mb-0">Ticket #{{ $ticket->ticket_number }}</h3>
                                        <span class="badge bg-{{ $ticket->status_badge }} fs-13 text-capitalize px-3 py-1">
                                            {{ str_replace('_', ' ', $ticket->status) }}
                                        </span>
                                    </div>
                                    <p class="text-muted mb-0 small">
                                        Category: <strong>{{ $ticket->category }}</strong> &bull; Submitted on {{ $ticket->created_at->format('d M, Y \a\t h:i A') }}
                                    </p>
                                </div>
                                <div>
                                    <a href="{{ route('dashboard.support') }}" class="btn btn-outline-secondary rounded-pill px-3">
                                        <i class="fa-solid fa-arrow-left me-1"></i> Back to Tickets
                                    </a>
                                </div>
                            </div>

                            {{-- Query Card --}}
                            <div class="mb-4">
                                <label class="fw-bold text-dark mb-2 d-flex align-items-center gap-2 fs-6">
                                    <i class="fa-solid fa-circle-question text-warning"></i> Your Submitted Query:
                                </label>
                                <div class="p-4 bg-light rounded-4 border">
                                    <h5 class="fw-bold text-dark mb-2">{{ $ticket->subject }}</h5>
                                    <div class="text-secondary" style="white-space: pre-wrap; font-size: 15px; line-height: 1.7;">{{ $ticket->message }}</div>
                                </div>
                            </div>

                            <hr class="text-muted opacity-25 my-4">

                            {{-- Admin Response Card --}}
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="fw-bold text-dark mb-0 fs-6 d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-shield-halved text-success"></i> Support Team Response:
                                    </label>
                                    @if ($ticket->replied_at)
                                        <small class="text-muted">Replied on {{ $ticket->replied_at->format('d M, Y \a\t h:i A') }}</small>
                                    @endif
                                </div>

                                @if ($ticket->admin_reply)
                                    <div class="p-4 bg-success-subtle border border-success-subtle rounded-4 text-dark" style="border-left: 5px solid #16a34a !important;">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="fa-solid fa-circle-check text-success fs-5"></i>
                                            <span class="fw-bold text-success">Official Response from Astrologer / Support Desk</span>
                                        </div>
                                        <div style="white-space: pre-wrap; font-size: 15px; line-height: 1.7;">{{ $ticket->admin_reply }}</div>
                                    </div>
                                @else
                                    <div class="p-4 bg-light rounded-4 text-center border">
                                        <i class="fa-solid fa-hourglass-half text-warning fs-3 mb-2 d-block"></i>
                                        <h6 class="fw-bold text-dark mb-1">Under Review</h6>
                                        <p class="text-muted small mb-0">
                                            Your ticket has been received and is currently under review by our team. You will see our reply right here once processed.
                                        </p>
                                    </div>
                                @endif
                            </div>

                            {{-- Quick Emergency Help Box --}}
                            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <small class="text-muted d-block">Need urgent assistance with an upcoming consultation?</small>
                                    <span class="fw-semibold text-dark">Contact our team directly on WhatsApp or Call</span>
                                </div>
                                <div class="d-flex gap-2">
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $supportMobile);
                                    @endphp
                                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 text-white">
                                        <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
                                    </a>
                                    <a href="tel:{{ $supportMobile }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                        <i class="fa-solid fa-phone me-1"></i> Call
                                    </a>
                                </div>
                            </div>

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

