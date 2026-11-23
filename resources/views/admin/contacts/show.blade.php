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
                        <p class="mb-2"><strong>Subject:</strong> <span class="badge bg-primary-subtle text-primary fs-12">{{ $contact->subject ?: 'No Subject' }}</span></p>
                        <p class="mb-0"><strong>Status:</strong>
                            <span class="badge {{ $contact->is_read ? 'bg-success' : 'bg-warning' }}">
                                {{ $contact->is_read ? 'Read' : 'Unread' }}
                            </span>
                        </p>
                    </div>
                </div>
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
