@extends('admin.layouts.app')

@section('title', 'Contest Registration Details')

@section('content')

<div class="container-fluid">

    <div class="py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">
                Contest Registration Details
            </h4>
            <p class="text-muted mb-0">
                View all users registered for this contest.
            </p>
        </div>

        <a href="{{ route('admin.contest-registrations.index') }}" class="btn btn-light">
            <i class="mdi mdi-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Contest</small>
                    <h5 class="mb-0 mt-2">{{ $contest->title }}</h5>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Category</small>
                    <h5 class="mb-0 mt-2">{{ $contest->category->name }}</h5>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Total Registrations</small>
                    <h5 class="mb-0 mt-2">{{ $registrations->total() }}</h5>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <small class="text-muted">Entry Fee</small>
                    <h5 class="mb-0 mt-2">
                        @if($contest->entry_fee > 0)
                            &#8377;{{ number_format($contest->entry_fee, 2) }}
                        @else
                            Free
                        @endif
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle datatable">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Registered At</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $registration)
                            <tr>
                                <td>{{ $loop->iteration + ($registrations->currentPage() - 1) * $registrations->perPage() }}</td>
                                <td>
                                    <strong>{{ $registration->user->name }}</strong>
                                </td>
                                <td>{{ $registration->user->email }}</td>
                                <td>{{ $registration->user->phone ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-info text-uppercase">
                                        {{ $registration->payment_method }}
                                    </span>
                                </td>
                                <td>
                                    @if($registration->status === 'registered')
                                        <span class="badge bg-success">Registered</span>
                                    @else
                                        <span class="badge bg-danger">Cancelled</span>
                                    @endif
                                </td>
                                <td>{{ $registration->created_at->format('d M Y h:i A') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.users.show', $registration->user_id) }}" class="btn btn-sm btn-primary">
                                        <i class="mdi mdi-account"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    No registrations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $registrations->links() }}
            </div>
        </div>
    </div>
</div>

@endsection
