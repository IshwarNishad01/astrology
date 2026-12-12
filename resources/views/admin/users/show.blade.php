@extends('admin.layouts.app')

@section('title', 'View User')

@section('content')
    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">User Details</h4>
                <p class="text-muted mb-0">{{ $user->name }}</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">
                    <i class="mdi mdi-pencil"></i> Edit
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                    <i class="mdi mdi-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body text-center">
                        <img src="{{ $user->avatar ? custom_asset('storage/' . $user->avatar) : custom_asset('admin/assets/images/users/avatar-1.jpg') }}"
                            class="rounded-circle border mb-3" width="160" height="160" style="object-fit: cover;">

                        <h5 class="mb-1">{{ $user->name }}</h5>
                        <p class="text-muted mb-0">{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Profile Information</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-muted small">Phone</label>
                                <div class="fw-semibold">{{ $user->phone ?? '-' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Gender</label>
                                <div class="fw-semibold">{{ $user->gender ?? '-' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">DOB</label>
                                <div class="fw-semibold">{{ $user->dob ? $user->dob->format('d M Y') : '-' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Pincode</label>
                                <div class="fw-semibold">{{ $user->pincode ?? '-' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">City</label>
                                <div class="fw-semibold">{{ $user->city ?? '-' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">State</label>
                                <div class="fw-semibold">{{ $user->state ?? '-' }}</div>
                            </div>
                            <div class="col-12">
                                <label class="text-muted small">Address</label>
                                <div class="fw-semibold">{{ $user->address ?? '-' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Verified</label>
                                <div>
                                    <span class="badge {{ $user->is_verified ? 'bg-success' : 'bg-warning' }}">
                                        {{ $user->is_verified ? 'Verified' : 'Pending' }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Status</label>
                                <div>
                                    <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $user->status ? 'Active' : 'Blocked' }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Role</label>
                                <div class="fw-semibold text-capitalize">{{ $user->role }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small">Created At</label>
                                <div class="fw-semibold">{{ $user->created_at->format('d M Y, h:i A') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
