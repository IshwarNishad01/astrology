@extends('admin.layouts.app')

@section('title', 'Services Management')

@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">Services & Packages</h4>
            <p class="text-muted mb-0">Manage your consultation packages, pricing, durations and deliverables</p>
        </div>

        <div class="d-flex gap-2">
            {{-- <a href="{{ route('admin.services.slots') }}" class="btn btn-outline-warning">
                <i class="mdi mdi-clock-outline me-1"></i> Timing &amp; Slots
            </a> --}}
            <a href="{{ route('service') }}" target="_blank" class="btn btn-outline-secondary">
                <i class="mdi mdi-eye-outline me-1"></i> View Live Page
            </a>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                <i class="mdi mdi-plus me-1"></i> Add New Service
            </a>
        </div>
    </div>

    {{-- Session Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Stats Cards Row --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card mb-0 shadow-none border">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 fs-13">Total Services</p>
                        <h4 class="mb-0 fw-bold">{{ $totalCount }}</h4>
                    </div>
                    <div class="avatar-sm bg-primary-subtle text-primary rounded d-flex align-items-center justify-content-center fs-20">
                        <i class="mdi mdi-room-service-outline"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-0 shadow-none border">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 fs-13">Main Packages (Top Cards)</p>
                        <h4 class="mb-0 fw-bold text-warning">{{ $packagesCount }}</h4>
                    </div>
                    <div class="avatar-sm bg-warning-subtle text-warning rounded d-flex align-items-center justify-content-center fs-20">
                        <i class="mdi mdi-star-circle-outline"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-0 shadow-none border">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 fs-13">Additional Services</p>
                        <h4 class="mb-0 fw-bold text-info">{{ $additionalCount }}</h4>
                    </div>
                    <div class="avatar-sm bg-info-subtle text-info rounded d-flex align-items-center justify-content-center fs-20">
                        <i class="mdi mdi-compass-outline"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Tabs & Table Card --}}
    <div class="card">
        <div class="card-header border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            {{-- Type Filter Tabs --}}
            <ul class="nav nav-pills card-header-pills">
                <li class="nav-item">
                    <a class="nav-link {{ !request('type') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                        All ({{ $totalCount }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('type') == 'package' ? 'active' : '' }}" href="{{ route('admin.services.index', ['type' => 'package']) }}">
                        Main Packages ({{ $packagesCount }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('type') == 'additional' ? 'active' : '' }}" href="{{ route('admin.services.index', ['type' => 'additional']) }}">
                        Additional Services ({{ $additionalCount }})
                    </a>
                </li>
            </ul>

            {{-- Search Box --}}
            <form action="{{ route('admin.services.index') }}" method="GET" class="d-flex align-items-center">
                @if(request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif
                <div class="input-group input-group-sm" style="width: 240px;">
                    <input type="text" name="search" class="form-control" placeholder="Search service..." value="{{ request('search') }}">
                    <button class="btn btn-light border" type="submit"><i class="mdi mdi-magnify"></i></button>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="text-center">#</th>
                            <th width="75">Image</th>
                            <th>Service Title &amp; Details</th>
                            <th width="140">Type</th>
                            <th width="160">Price / Fee</th>
                            <th width="130">Duration</th>
                            <th width="100">Status</th>
                            <th width="130" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $index => $service)
                            @php
                                $imgSrc = null;
                                if ($service->image) {
                                    $imgSrc = str_starts_with($service->image, 'assets/') ? custom_asset($service->image) : custom_asset('storage/' . $service->image);
                                }
                            @endphp
                            <tr>
                                <td class="text-center fw-bold text-muted">
                                    {{ $service->sort_order ?: ($index + 1) }}
                                </td>
                                <td>
                                    @if ($imgSrc)
                                        <img src="{{ $imgSrc }}" alt="{{ $service->title }}" width="56" height="56" class="rounded object-fit-cover border">
                                    @else
                                        <div class="rounded bg-light text-muted d-flex align-items-center justify-content-center border" style="width: 56px; height: 56px;">
                                            <i class="mdi mdi-image-off fs-20"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark fs-14">{{ $service->title }}</div>
                                    @if($service->tagline)
                                        <div class="text-muted fs-12 mb-1" style="max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $service->tagline }}
                                        </div>
                                    @endif
                                    <small class="text-muted">Slug: <code>{{ $service->slug }}</code></small>
                                </td>
                                <td>
                                    @if($service->service_type === 'package')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fs-12">
                                            <i class="mdi mdi-star-outline me-1"></i> Main Package
                                        </span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fs-12">
                                            <i class="mdi mdi-tag-outline me-1"></i> Additional
                                        </span>
                                    @endif
                                    @if($service->badge)
                                        <div class="mt-1">
                                            <small class="badge bg-light text-dark border">{{ $service->badge }}</small>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark fs-14">{{ $service->price }}</div>
                                    @if($service->price_note)
                                        <small class="text-muted fs-11 d-block">{{ $service->price_note }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1">
                                        <i class="mdi mdi-clock-outline me-1"></i> {{ $service->duration_minutes }} Mins
                                    </span>
                                    @if($service->duration_text && $service->duration_text !== ($service->duration_minutes . ' Minutes Consultation'))
                                        <small class="text-muted fs-11 d-block mt-1">{{ Str::limit($service->duration_text, 20) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.services.toggle-status', $service->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm p-0 border-0" title="Click to toggle status">
                                            @if ($service->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        {{-- Live View Button --}}
                                        <a href="{{ route('service.details', ['slug' => $service->slug]) }}" target="_blank" class="btn btn-sm btn-soft-secondary" title="View Live Page">
                                            <i class="mdi mdi-eye"></i>
                                        </a>

                                        {{-- Edit Button --}}
                                        <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-soft-primary" title="Edit Service">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>

                                        {{-- Delete Button --}}
                                        <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this service?');"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger" title="Delete Service">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="mdi mdi-information-outline fs-24 d-block mb-1"></i>
                                    No services found. Click "Add New Service" to create one!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($services->hasPages())
                <div class="card-footer d-flex justify-content-end py-2">
                    {{ $services->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

