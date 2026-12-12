@extends('admin.layouts.app')

@section('title', 'View Contact Inquiry')

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Contact Inquiry</h4>
                <p class="text-muted mb-0">{{ $contact->subject ?? 'No Subject' }}</p>
            </div>

            <a href="{{ route('admin.contacts.index') }}" class="btn btn-light">
                <i class="mdi mdi-arrow-left"></i> Back
            </a>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Sender Info</h5>
                        <p class="mb-2"><strong>Name:</strong> {{ $contact->name }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ $contact->email }}</p>
                        <p class="mb-2"><strong>Phone:</strong> {{ $contact->phone ?? '-' }}</p>
                        @if($contact->service)
                            <p class="mb-2"><strong>Service:</strong> <span class="badge bg-info-subtle text-info fs-12">{{ $contact->service }}</span></p>
                        @endif
                        @if($contact->booking_date || $contact->booking_time)
                            <p class="mb-2"><strong>Booking Slot:</strong> {{ $contact->booking_date ?? '' }} {{ $contact->booking_time ? '('.$contact->booking_time.')' : '' }}</p>
                        @endif
                        <p class="mb-2"><strong>Subject:</strong> <span class="badge bg-primary-subtle text-primary fs-12">{{ $contact->subject ?: 'No Subject' }}</span></p>
                        <p class="mb-0"><strong>Status:</strong>
                            <span class="badge {{ $contact->is_read ? 'bg-success' : 'bg-warning' }}">
                                {{ $contact->is_read ? 'Read' : 'Unread' }}
                            </span>
                        </p>
                    </div>
                </div>

                {{-- Client Intake Protocol: Birth Parameters --}}
                @if ($contact->birth_date || $contact->birth_time || $contact->birth_place)
                    <div class="card mt-3">
                        <div class="card-body">
                            <h5 class="mb-3 text-primary"><i class="mdi mdi-star-circle-outline me-1"></i> Natal Intake Parameters</h5>
                            <p class="mb-2"><strong>Birth Date:</strong> {{ $contact->birth_date ?: 'Not specified' }}</p>
                            <p class="mb-2"><strong>Birth Time:</strong> {{ $contact->birth_time ?: 'Not specified' }}</p>
                            <p class="mb-0"><strong>Birth Place:</strong> {{ $contact->birth_place ?: 'Not specified' }}</p>
                        </div>
                    </div>
                @endif

                {{-- Architectural Floorplan Attachment --}}
                @if ($contact->floorplan_file)
                    <div class="card mt-3 border border-warning">
                        <div class="card-body">
                            <h5 class="mb-2 text-warning"><i class="mdi mdi-floor-plan me-1"></i> Architectural Floorplan</h5>
                            <p class="text-muted fs-12 mb-3">Client uploaded CAD/blueprint layout for Vastu Spatial Audit.</p>
                            <a href="{{ custom_asset('storage/' . $contact->floorplan_file) }}" target="_blank" class="btn btn-warning btn-sm w-100 fw-semibold">
                                <i class="mdi mdi-download me-1"></i> View / Download Floorplan
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Message</h5>
                        @if ($contact->subject)
                            <div class="mb-3 pb-2 border-bottom">
                                <span class="text-muted fs-12 d-block">Subject:</span>
                                <h6 class="fw-bold mb-0 text-dark">{{ $contact->subject }}</h6>
                            </div>
                        @endif
                        <div class="border rounded-3 p-3 bg-light">
                            {{ $contact->message }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
