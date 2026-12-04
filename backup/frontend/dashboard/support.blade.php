@extends('frontend.layouts.app')

@section('title', 'Help & Support')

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

                {{-- Main Content --}}
                <div class="col-lg-9 col-xl-10">

                    {{-- Top Card --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">

                            {{-- Header & Create Button --}}
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                                <div>
                                    <h3 class="fw-bold mb-1">
                                        <i class="fa-solid fa-headset text-warning me-2"></i> Support & Help Desk
                                    </h3>
                                    <p class="text-muted mb-0">
                                        View and track all your support inquiries and consultation questions.
                                    </p>
                                </div>
                                <div>
                                    <a href="{{ route('dashboard.support.create') }}"
                                        class="btn btn-warning px-4 py-2 text-white fw-bold rounded-pill shadow-sm">
                                        <i class="fa-solid fa-plus me-1"></i> Create Ticket
                                    </a>
                                </div>
                            </div>

                            {{-- Alert Messages --}}
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show my-3" role="alert">
                                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            {{-- Stat Pills --}}
                            <div class="row g-3 mb-3">
                                <div class="col-6 col-md-4">
                                    <div class="p-3 bg-light rounded-3 border-start border-4 border-warning d-flex align-items-center justify-content-between">
                                        <div>
                                            <small class="text-muted d-block fw-semibold">Total Tickets</small>
                                            <h4 class="fw-bold mb-0 text-dark">{{ $stats['total'] }}</h4>
                                        </div>
                                        <i class="fa-solid fa-ticket text-warning fs-3 opacity-50"></i>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="p-3 bg-light rounded-3 border-start border-4 border-info d-flex align-items-center justify-content-between">
                                        <div>
                                            <small class="text-muted d-block fw-semibold">Open / In Progress</small>
                                            <h4 class="fw-bold mb-0 text-info">{{ $stats['open'] }}</h4>
                                        </div>
                                        <i class="fa-solid fa-clock-rotate-left text-info fs-3 opacity-50"></i>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="p-3 bg-light rounded-3 border-start border-4 border-success d-flex align-items-center justify-content-between">
                                        <div>
                                            <small class="text-muted d-block fw-semibold">Resolved</small>
                                            <h4 class="fw-bold mb-0 text-success">{{ $stats['resolved'] }}</h4>
                                        </div>
                                        <i class="fa-solid fa-circle-check text-success fs-3 opacity-50"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Quick Contact Pills --}}
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between bg-white">
                                        <div class="d-flex align-items-center gap-3">
                                            <i class="fa-solid fa-phone text-warning fs-4"></i>
                                            <div>
                                                <small class="text-muted d-block">Urgent Call / WhatsApp</small>
                                                <span class="fw-bold text-dark">{{ $supportMobile }}</span>
                                            </div>
                                        </div>
                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $supportMobile);
                                        @endphp
                                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank"
                                            class="btn btn-sm btn-success rounded-pill px-3 text-white">
                                            <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between bg-white">
                                        <div class="d-flex align-items-center gap-3">
                                            <i class="fa-solid fa-envelope text-warning fs-4"></i>
                                            <div>
                                                <small class="text-muted d-block">Email Helpdesk</small>
                                                <span class="fw-bold text-dark text-truncate" style="max-width: 180px;">{{ $supportEmail }}</span>
                                            </div>
                                        </div>
                                        <a href="mailto:{{ $supportEmail }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                            <i class="fa-solid fa-paper-plane me-1"></i> Mail Us
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Tickets Table Card --}}
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div>
                                    <h4 class="fw-bold mb-1">
                                        <i class="fa-solid fa-list-check text-warning me-2"></i> My Support Tickets
                                    </h4>
                                    <p class="text-muted small mb-0">Track responses and status of your submitted tickets</p>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle custom-table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Ticket #</th>
                                            <th>Subject & Category</th>
                                            <th>Priority</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th class="text-end pe-3">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($tickets as $ticket)
                                            <tr>
                                                <td>
                                                    <span class="fw-bold text-dark">{{ $ticket->ticket_number }}</span>
                                                    @if ($ticket->admin_reply)
                                                        <span class="badge bg-success-subtle text-success d-block mt-1" style="font-size: 11px;">
                                                            <i class="fa-solid fa-check-double me-1"></i> Reply Ready
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 250px;">
                                                        {{ $ticket->subject }}
                                                    </div>
                                                    <small class="badge bg-light text-muted border">
                                                        {{ $ticket->category }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ $ticket->priority_badge }}-subtle text-{{ $ticket->priority_badge }} text-capitalize">
                                                        {{ $ticket->priority }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ $ticket->status_badge }} text-capitalize">
                                                        {{ str_replace('_', ' ', $ticket->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted d-block">{{ $ticket->created_at->format('d M, Y') }}</small>
                                                    <small class="text-muted">{{ $ticket->created_at->format('h:i A') }}</small>
                                                </td>
                                                <td class="text-end pe-3">
                                                    <a href="{{ route('dashboard.support.show', $ticket->id) }}"
                                                        class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-semibold">
                                                        <i class="fa-solid fa-eye me-1"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5 text-muted">
                                                    <i class="fa-solid fa-ticket-simple fs-1 text-muted opacity-25 d-block mb-3"></i>
                                                    <h6 class="fw-semibold text-dark mb-1">No Support Tickets Found</h6>
                                                    <p class="text-muted small mb-3">You haven't raised any support inquiries yet.</p>
                                                    <a href="{{ route('dashboard.support.create') }}"
                                                        class="btn btn-warning px-4 text-white rounded-pill fw-semibold shadow-sm">
                                                        <i class="fa-solid fa-plus me-1"></i> Create Your First Ticket
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($tickets->hasPages())
                                <div class="mt-4">
                                    {{ $tickets->links() }}
                                </div>
                            @endif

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
