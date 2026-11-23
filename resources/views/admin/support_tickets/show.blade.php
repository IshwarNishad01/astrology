@extends('admin.layouts.app')

@section('title', 'Ticket Details - ' . $ticket->ticket_number)

@section('content')
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">
                    Ticket #{{ $ticket->ticket_number }}
                    <span class="badge bg-{{ $ticket->status_badge }} fs-12 ms-2 text-capitalize">
                        {{ str_replace('_', ' ', $ticket->status) }}
                    </span>
                </h4>
                <p class="text-muted mb-0">Submitted on {{ $ticket->created_at->format('d M, Y \a\t h:i A') }}</p>
            </div>

            <a href="{{ route('admin.support-tickets.index') }}" class="btn btn-outline-secondary">
                <i class="mdi mdi-arrow-left me-1"></i> Back to Tickets
            </a>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-3">

            {{-- Left Column: User & Ticket Meta --}}
            <div class="col-lg-4">

                {{-- Customer Info Card --}}
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fs-15">Customer Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="avatar-md rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fs-20 fw-bold" style="width: 48px; height: 48px;">
                                {{ strtoupper(substr($ticket->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $ticket->user->name ?? 'User #' . $ticket->user_id }}</h6>
                                <small class="text-muted">{{ $ticket->user->email ?? 'No email' }}</small>
                            </div>
                        </div>

                        <hr class="opacity-25 my-3">

                        <p class="mb-2"><span class="text-muted">Phone:</span> <span class="fw-semibold ms-1">{{ $ticket->user->phone ?? 'Not provided' }}</span></p>
                        <p class="mb-2"><span class="text-muted">Member Since:</span> <span class="ms-1">{{ $ticket->user ? $ticket->user->created_at->format('d M, Y') : '-' }}</span></p>
                        <p class="mb-0"><span class="text-muted">Total Tickets:</span> <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $ticket->user ? $ticket->user->supportTickets()->count() : 1 }}</span></p>
                    </div>
                </div>

                {{-- Ticket Details & Quick Status Card --}}
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fs-15">Ticket Meta</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><span class="text-muted">Ticket ID:</span> <span class="fw-bold ms-1">{{ $ticket->ticket_number }}</span></p>
                        <p class="mb-2"><span class="text-muted">Category:</span> <span class="badge bg-info-subtle text-info ms-1">{{ $ticket->category }}</span></p>
                        <p class="mb-2"><span class="text-muted">Priority:</span>
                            <span class="badge bg-{{ $ticket->priority_badge }}-subtle text-{{ $ticket->priority_badge }} text-capitalize ms-1">
                                {{ $ticket->priority }}
                            </span>
                        </p>
                        <p class="mb-0"><span class="text-muted">Current Status:</span>
                            <span class="badge bg-{{ $ticket->status_badge }} text-capitalize ms-1">
                                {{ str_replace('_', ' ', $ticket->status) }}
                            </span>
                        </p>
                    </div>
                </div>

            </div>

            {{-- Right Column: Message & Reply --}}
            <div class="col-lg-8">

                {{-- Customer Query Card --}}
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <span class="badge bg-primary-subtle text-primary me-2">Customer Query</span>
                            <small class="text-muted">{{ $ticket->created_at->format('d M, Y \a\t h:i A') }}</small>
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary">{{ $ticket->category }}</span>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">{{ $ticket->subject }}</h5>
                        <div class="border rounded-3 p-3" style="background: rgba(125, 125, 125, 0.08); white-space: pre-wrap; font-size: 14.5px; line-height: 1.6;">{{ $ticket->message }}</div>
                    </div>
                </div>

                {{-- Previous Response (if exists) --}}
                @if ($ticket->admin_reply)
                    <div class="card mb-3 border-start border-4 border-success">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <span class="badge bg-success-subtle text-success me-2">
                                    <i class="mdi mdi-check-all"></i> Admin Response
                                </span>
                                <small class="text-muted">Replied on {{ $ticket->replied_at ? $ticket->replied_at->format('d M, Y \a\t h:i A') : '-' }}</small>
                            </div>
                            <span class="badge bg-success">Answered</span>
                        </div>
                        <div class="card-body">
                            <div class="border border-success rounded-3 p-3" style="background: rgba(22, 163, 74, 0.1); white-space: pre-wrap; font-size: 14.5px; line-height: 1.6;">{{ $ticket->admin_reply }}</div>
                        </div>
                    </div>
                @endif

                {{-- Reply Form Card --}}
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0 fs-15">
                            <i class="mdi mdi-reply text-primary me-1"></i>
                            {{ $ticket->admin_reply ? 'Update Response' : 'Reply to Customer' }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.support-tickets.reply', $ticket->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Your Reply / Solution
                                    <small class="text-muted fw-normal">(Optional if you only want to change status)</small>
                                </label>
                                <textarea name="admin_reply" rows="5" class="form-control"
                                    placeholder="Write a reply for the customer (optional)...">{{ old('admin_reply', $ticket->admin_reply) }}</textarea>
                                <small class="text-muted">If provided, this response will be visible on the customer's dashboard.</small>
                            </div>

                            <div class="row align-items-center g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Ticket Status:</label>
                                    <select name="status" class="form-select">
                                        <option value="open" {{ old('status', $ticket->status) == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="in_progress" {{ old('status', $ticket->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="resolved" {{ old('status', $ticket->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                        <option value="closed" {{ old('status', $ticket->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </div>

                                <div class="col-md-6 text-md-end mt-md-4">
                                    <button type="submit" class="btn btn-primary px-4 py-2">
                                        <i class="mdi mdi-check-circle me-1"></i> Save & Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

        </div>

    </div>
@endsection
