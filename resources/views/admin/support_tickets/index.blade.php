@extends('admin.layouts.app')

@section('title', 'Support Tickets')

@section('content')
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Support Tickets</h4>
                <p class="text-muted mb-0">Manage customer complaints, inquiries, and consultation queries</p>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Stat Cards --}}
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fs-13 mb-1">Total Tickets</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['total'] }}</h3>
                            </div>
                            <div class="avatar-sm rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <iconify-icon icon="solar:chat-round-dots-bold" class="fs-22"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fs-13 mb-1">Open / New</h6>
                                <h3 class="mb-0 fw-bold text-warning">{{ $stats['open'] }}</h3>
                            </div>
                            <div class="avatar-sm rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <iconify-icon icon="solar:clock-circle-bold" class="fs-22"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fs-13 mb-1">In Progress</h6>
                                <h3 class="mb-0 fw-bold text-info">{{ $stats['in_progress'] }}</h3>
                            </div>
                            <div class="avatar-sm rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <iconify-icon icon="solar:hourglass-bold" class="fs-22"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-muted fs-13 mb-1">Resolved</h6>
                                <h3 class="mb-0 fw-bold text-success">{{ $stats['resolved'] }}</h3>
                            </div>
                            <div class="avatar-sm rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <iconify-icon icon="solar:check-circle-bold" class="fs-22"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters & Search Card --}}
        <div class="card mb-3">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    {{-- Status Tabs --}}
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.support-tickets.index', ['status' => 'all', 'search' => $search]) }}"
                            class="btn btn-sm {{ $status == 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                            All
                        </a>
                        <a href="{{ route('admin.support-tickets.index', ['status' => 'open', 'search' => $search]) }}"
                            class="btn btn-sm {{ $status == 'open' ? 'btn-warning' : 'btn-outline-secondary' }}">
                            Open
                        </a>
                        <a href="{{ route('admin.support-tickets.index', ['status' => 'in_progress', 'search' => $search]) }}"
                            class="btn btn-sm {{ $status == 'in_progress' ? 'btn-info' : 'btn-outline-secondary' }}">
                            In Progress
                        </a>
                        <a href="{{ route('admin.support-tickets.index', ['status' => 'resolved', 'search' => $search]) }}"
                            class="btn btn-sm {{ $status == 'resolved' ? 'btn-success' : 'btn-outline-secondary' }}">
                            Resolved
                        </a>
                        <a href="{{ route('admin.support-tickets.index', ['status' => 'closed', 'search' => $search]) }}"
                            class="btn btn-sm {{ $status == 'closed' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                            Closed
                        </a>
                    </div>

                    {{-- Search Form --}}
                    <form method="GET" action="{{ route('admin.support-tickets.index') }}" class="d-flex gap-2">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <input type="text" name="search" class="form-control form-control-sm"
                            placeholder="Search ticket #, user..." value="{{ $search }}">
                        <button type="submit" class="btn btn-sm btn-primary">Search</button>
                        @if ($search)
                            <a href="{{ route('admin.support-tickets.index', ['status' => $status]) }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                        @endif
                    </form>

                </div>
            </div>
        </div>

        {{-- Tickets Table Card --}}
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Ticket #</th>
                                <th>User</th>
                                <th>Subject & Category</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Submitted At</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('admin.support-tickets.show', $ticket->id) }}" class="fw-bold text-primary">
                                            {{ $ticket->ticket_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $ticket->user->name ?? 'User #' . $ticket->user_id }}</div>
                                        <small class="text-muted">{{ $ticket->user->email ?? '-' }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-truncate" style="max-width: 250px;">
                                            {{ $ticket->subject }}
                                        </div>
                                        <small class="badge bg-secondary-subtle text-secondary">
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
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.support-tickets.show', $ticket->id) }}"
                                                class="btn btn-sm btn-primary" title="View & Reply">
                                                <i class="mdi mdi-reply"></i> Reply
                                            </a>
                                            <form action="{{ route('admin.support-tickets.destroy', $ticket->id) }}"
                                                method="POST" onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <iconify-icon icon="solar:inbox-line-bold" class="fs-48 text-muted mb-2"></iconify-icon>
                                        <p class="mb-0">No support tickets found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($tickets->hasPages())
                <div class="card-footer py-3">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection
