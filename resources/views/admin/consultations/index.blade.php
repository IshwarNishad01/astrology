@extends('admin.layouts.app')

@section('title', 'Consultation Bookings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h4 class="mb-0">Consultation Bookings</h4>
        <form method="GET" action="{{ route('admin.consultations.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <select name="source" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                <option value="">All Sources</option>
                <option value="book-consultation" @selected(request('source') === 'book-consultation')>Book a Consultation</option>
                <option value="astro-vastu" @selected(request('source') === 'astro-vastu')>Astro-Vastu</option>
                <option value="interior-design" @selected(request('source') === 'interior-design')>Interior Design</option>
            </select>
            <select name="booking_status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="pending" @selected(request('booking_status') === 'pending')>Pending</option>
                <option value="confirmed" @selected(request('booking_status') === 'confirmed')>Confirmed</option>
                <option value="rescheduled" @selected(request('booking_status') === 'rescheduled')>Rescheduled</option>
                <option value="completed" @selected(request('booking_status') === 'completed')>Completed</option>
                <option value="cancelled" @selected(request('booking_status') === 'cancelled')>Cancelled</option>
            </select>
            <select name="payment_status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                <option value="">All Payments</option>
                <option value="pending" @selected(request('payment_status') === 'pending')>Pending</option>
                <option value="completed" @selected(request('payment_status') === 'completed')>Paid</option>
            </select>
            <select name="unread_chat" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                <option value="">All Chats</option>
                <option value="1" @selected(request('unread_chat') === '1')>Unread Chats Only</option>
            </select>
            @if (request('source') || request('booking_status') || request('payment_status') || request('unread_chat'))
                <a href="{{ route('admin.consultations.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle datatable mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Source &amp; Service</th>
                        <th>Client</th>
                        <th>Preferred Schedule</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $b)
                        <tr>
                            <td>{{ $b->id }}</td>
                            <td>
                                <span class="badge bg-secondary mb-1">{{ $b->source }}</span><br>
                                <strong>{{ $b->service }}</strong>
                            </td>
                            <td>
                                <strong>{{ $b->name }}</strong><br>
                                <span class="small text-muted">{{ $b->email }} · {{ $b->phone }}</span>
                            </td>
                            <td>
                                <div>{{ $b->preferred_date }} {{ $b->preferred_time }}</div>
                                <div class="small text-muted">{{ $b->timezone }}</div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $b->booking_status === 'confirmed' ? 'success' : ($b->booking_status === 'completed' ? 'info' : ($b->booking_status === 'cancelled' ? 'danger' : 'warning text-dark')) }}">
                                    {{ ucfirst($b->booking_status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $b->payment_status === 'completed' ? 'success' : 'light text-dark border' }}">
                                    {{ ucfirst($b->payment_status) }}
                                </span>
                                @if ($b->fee_amount)
                                    <div class="small mt-1">₹{{ number_format($b->fee_amount, 2) }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.consultations.show', $b->id) }}" class="btn btn-sm btn-outline-primary position-relative" title="View & Manage">
                                    <i class="fa fa-eye"></i> View
                                    @if (($b->unread_client_messages_count ?? 0) > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $b->unread_client_messages_count }}
                                        </span>
                                    @endif
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No consultation requests yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
