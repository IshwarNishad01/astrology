@extends('admin.layouts.app')

@section('title', 'Contact Inquiries')

@section('content')
    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Contact Inquiries</h4>
                <p class="text-muted mb-0">Messages submitted from the frontend contact form</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle datatable">
                        <thead>
                            <tr>
                                <th width="60">#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th width="120">Status</th>
                                <th width="170">Created At</th>
                                <th width="150" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contacts as $contact)
                                <tr>
                                    {{-- <td>{{ $loop->iteration }}</td> --}}
                                    <td>{{ $contacts->firstItem() + $loop->index }}</td>
                                    <td>{{ $contact->name }}</td>
                                    <td>{{ $contact->email }}</td>
                                    <td>
                                        @if ($contact->subject)
                                            <span class="badge bg-primary-subtle text-primary">{{ $contact->subject }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                        @if ($contact->floorplan_file)
                                            <span class="badge bg-warning-subtle text-warning ms-1" title="Architectural Floorplan Attached"><i class="mdi mdi-attachment"></i> Plan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($contact->is_read)
                                            <span class="badge bg-success">Read</span>
                                        @else
                                            <span class="badge bg-warning">Unread</span>
                                        @endif
                                    </td>
                                    <td>{{ $contact->created_at->format('d M Y h:i A') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.contacts.show', $contact->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="mdi mdi-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger deleteBtn"
                                            data-url="{{ route('admin.contacts.destroy', $contact->id) }}"
                                            data-name="{{ $contact->name }}">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        No contact inquiries found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $contacts->links() }}
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection
