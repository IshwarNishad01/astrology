@extends('admin.layouts.app')

@section('title', 'Consultation Bookings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h4 class="mb-0">Consultation Bookings</h4>
        <form method="GET" class="d-flex gap-2">
            <select name="source" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Sources</option>
                <option value="book-consultation" @selected(request('source') === 'book-consultation')>Book a Consultation</option>
                <option value="astro-vastu" @selected(request('source') === 'astro-vastu')>Astro-Vastu</option>
                <option value="interior-design" @selected(request('source') === 'interior-design')>Interior Design</option>
            </select>
            <select name="booking_status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="pending" @selected(request('booking_status') === 'pending')>Pending</option>
                <option value="confirmed" @selected(request('booking_status') === 'confirmed')>Confirmed</option>
                <option value="rescheduled" @selected(request('booking_status') === 'rescheduled')>Rescheduled</option>
                <option value="cancelled" @selected(request('booking_status') === 'cancelled')>Cancelled</option>
            </select>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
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
                                <span class="badge bg-{{ $b->booking_status === 'confirmed' ? 'success' : ($b->booking_status === 'cancelled' ? 'danger' : 'warning text-dark') }}">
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
                                <a href="{{ route('admin.consultations.show', $b->id) }}" class="btn btn-sm btn-outline-primary" title="View & Manage">
                                    <i class="fa fa-eye"></i> View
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

    <div class="mt-3">{{ $bookings->links() }}</div>
</div>
@endsection
