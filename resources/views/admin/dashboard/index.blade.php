@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@php
    try {
        $appName = \App\Models\Setting::where('key', 'app_name')->value('value');
    } catch (\Throwable $e) {
        $appName = config('app.name', 'Veda Vastu Design Studio');
    }
@endphp

@section('content')
    <div class="container-fluid">
        <!-- Page Title & Header -->
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Veda Vastu Admin Dashboard</h4>
                <p class="text-muted fs-13 mb-0">Live overview of new bookings, Veda Score leads, inquiries, and Razorpay payments.</p>
            </div>

            <div class="text-end mt-2 mt-sm-0">
                <ol class="breadcrumb m-0 py-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="text-primary" target="_blank">
                            {{ $appName ?: config('app.name', 'Veda Vastu Design Studio') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>

        <!-- Live Pending Action Strip -->
        <div class="alert alert-light border d-flex flex-wrap align-items-center justify-content-between gap-2 p-2 px-3 rounded-3 mb-3" role="alert">
            <div class="d-flex flex-wrap align-items-center gap-2 fs-13">
                <span class="badge bg-primary text-white rounded-pill px-2 py-1">
                    <i class="mdi mdi-bell-ring-outline me-1"></i>Action Queue
                </span>
                <a href="{{ route('admin.consultations.index') }}" class="badge bg-warning-subtle text-warning text-decoration-none px-2 py-1">
                    Pending Bookings: <strong>{{ $pendingConsultationsCount }}</strong>
                </a>
                <a href="{{ route('admin.consultations.index', ['unread_chat' => 1]) }}" class="badge bg-primary-subtle text-primary text-decoration-none px-2 py-1">
                    Unread Chat Msgs: <strong>{{ $unreadChatMessagesCount }}</strong>
                </a>
                <a href="{{ route('admin.veda-scores.index') }}" class="badge bg-info-subtle text-info text-decoration-none px-2 py-1">
                    New Veda Scores: <strong>{{ $unreadVedaScoresCount }}</strong>
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="badge bg-danger-subtle text-danger text-decoration-none px-2 py-1">
                    Unread Contacts: <strong>{{ $unreadContactsCount }}</strong>
                </a>
                <a href="{{ route('admin.support-tickets.index') }}" class="badge bg-secondary-subtle text-secondary text-decoration-none px-2 py-1">
                    Open Tickets: <strong>{{ $openTicketsCount }}</strong>
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="badge bg-success-subtle text-success text-decoration-none px-2 py-1">
                    Pending Reviews: <strong>{{ $pendingReviewsCount }}</strong>
                </a>
            </div>
            <div class="d-none d-md-flex align-items-center gap-2 fs-13 text-muted">
                <i class="mdi mdi-calendar-today text-primary"></i>{{ now()->format('d M Y') }}
            </div>
        </div>

        <!-- Top 5 KPI Metric Cards -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-5 g-3">
            <!-- 1: Clients -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="mb-2 text-muted fs-14 fw-medium">Total Clients</p>
                        <h3 class="mb-2 fs-24 text-dark fw-bold">{{ number_format($totalClients) }}</h3>
                        <div class="d-flex align-items-center justify-content-between fs-13">
                            <span class="text-success fw-medium">+{{ $newClientsThisMonth }} this month</span>
                            <a href="{{ route('admin.users.index') }}" class="text-primary">View &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2: Consultations -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="mb-2 text-muted fs-14 fw-medium">Consultations</p>
                        <h3 class="mb-2 fs-24 text-dark fw-bold">{{ number_format($totalConsultations) }}</h3>
                        <div class="d-flex align-items-center justify-content-between fs-13">
                            <span class="text-warning fw-medium">{{ $pendingConsultationsCount }} pending &bull; {{ $completedConsultationsCount }} done</span>
                            <a href="{{ route('admin.consultations.index') }}" class="text-primary">View &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3: Veda Score Leads -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="mb-2 text-muted fs-14 fw-medium">Veda Score Leads</p>
                        <h3 class="mb-2 fs-24 text-dark fw-bold">{{ number_format($totalVedaScores) }}</h3>
                        <div class="d-flex align-items-center justify-content-between fs-13">
                            <span class="text-info fw-medium">{{ $todayVedaScoresCount }} today ({{ $unreadVedaScoresCount }} unread)</span>
                            <a href="{{ route('admin.veda-scores.index') }}" class="text-primary">View &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4: Contact Inquiries & Support -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="mb-2 text-muted fs-14 fw-medium">Contact Inquiries</p>
                        <h3 class="mb-2 fs-24 text-dark fw-bold">{{ number_format($totalContacts) }}</h3>
                        <div class="d-flex align-items-center justify-content-between fs-13">
                            <span class="text-danger fw-medium">{{ $unreadContactsCount }} unread &bull; {{ $openTicketsCount }} tickets</span>
                            <a href="{{ route('admin.contacts.index') }}" class="text-primary">View &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5: Collected Revenue -->
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <p class="mb-2 text-muted fs-14 fw-medium">Collected Revenue</p>
                        <h3 class="mb-1 fs-22 text-success fw-bold">₹{{ number_format($completedInrRevenue, 2) }}</h3>
                        <div class="d-flex align-items-center justify-content-between fs-13">
                            <span class="text-muted">
                                @if($completedUsdRevenue > 0)
                                    +${{ number_format($completedUsdRevenue, 2) }} USD
                                @else
                                    ₹{{ number_format($pendingFeesInr, 0) }} pending
                                @endif
                            </span>
                            <a href="{{ route('admin.transcations') }}" class="text-primary">Txns &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Middle 3 Columns: New Bookings, New Veda Score Leads, New Contact Inquiries -->
        <div class="row mt-3 g-3">
            <!-- New Consultation Bookings (Latest 5) -->
            <div class="col-md-6 col-xl-4">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">New Bookings</h5>
                        <a href="{{ route('admin.consultations.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($latestBookings as $booking)
                                @php
                                    $statusBadge = match($booking->booking_status) {
                                        'confirmed' => 'bg-success-subtle text-success',
                                        'completed' => 'bg-info-subtle text-info',
                                        'cancelled' => 'bg-danger-subtle text-danger',
                                        'rescheduled' => 'bg-primary-subtle text-primary',
                                        default => 'bg-warning-subtle text-warning',
                                    };
                                @endphp
                                <li class="list-group-item p-3">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div style="min-width: 0;">
                                            <h6 class="mb-0 fs-14 fw-semibold text-truncate">
                                                <a href="{{ route('admin.consultations.show', $booking->id) }}" class="text-dark">
                                                    {{ $booking->name }}
                                                </a>
                                            </h6>
                                            <small class="text-muted d-block text-truncate">{{ $booking->service }}</small>
                                            <small class="text-muted">
                                                <i class="mdi mdi-calendar-clock me-1"></i>{{ $booking->preferred_date }} {{ $booking->preferred_time }}
                                            </small>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <span class="badge {{ $statusBadge }}">{{ ucfirst($booking->booking_status ?? 'pending') }}</span>
                                            <div class="mt-1">
                                                <a href="{{ route('admin.consultations.show', $booking->id) }}" class="fs-12 text-primary">Manage &rarr;</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item p-4 text-center text-muted">No consultation bookings yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <!-- New Veda Score Leads (Latest 5) -->
            <div class="col-md-6 col-xl-4">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">New Veda Score Leads</h5>
                        <a href="{{ route('admin.veda-scores.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($latestVedaScores as $lead)
                                @php
                                    $digits = preg_replace('/\D/', '', $lead->phone ?? '');
                                    $waNum = strlen($digits) === 10 ? '91' . $digits : $digits;
                                    $scoreBadge = $lead->total_score >= 80 ? 'bg-success' : ($lead->total_score >= 65 ? 'bg-info' : ($lead->total_score >= 50 ? 'bg-warning text-dark' : 'bg-danger'));
                                @endphp
                                <li class="list-group-item p-3">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div style="min-width: 0;">
                                            <h6 class="mb-0 fs-14 fw-semibold">
                                                {{ $lead->name ?: 'Anonymous' }}
                                                @if(!$lead->is_read)
                                                    <span class="badge bg-warning text-dark ms-1">New</span>
                                                @endif
                                            </h6>
                                            <small class="text-muted d-block">{{ $lead->property_type ?: '-' }} @if($lead->city) &bull; {{ $lead->city }} @endif</small>
                                            @if($lead->phone)
                                                <small>
                                                    @if($waNum)
                                                        <a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noopener" class="text-success">
                                                            <i class="mdi mdi-whatsapp"></i> {{ $lead->phone }}
                                                        </a>
                                                    @else
                                                        {{ $lead->phone }}
                                                    @endif
                                                </small>
                                            @endif
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <span class="badge {{ $scoreBadge }}">{{ $lead->total_score }}/100</span>
                                            <small class="text-muted d-block mt-1">{{ $lead->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item p-4 text-center text-muted">No Veda Score checks yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <!-- New Contact Inquiries (Latest 5) -->
            <div class="col-md-12 col-xl-4">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">New Contact Inquiries</h5>
                        <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($latestContacts as $contact)
                                <li class="list-group-item p-3">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div style="min-width: 0;">
                                            <h6 class="mb-0 fs-14 fw-semibold">
                                                <a href="{{ route('admin.contacts.show', $contact->id) }}" class="text-dark">
                                                    {{ $contact->name }}
                                                </a>
                                                @if(!$contact->is_read)
                                                    <span class="badge bg-warning text-dark ms-1">Unread</span>
                                                @endif
                                            </h6>
                                            <small class="text-muted d-block text-truncate">{{ $contact->service ?: $contact->subject ?: 'Enquiry' }}</small>
                                            <small class="text-muted">{{ $contact->email }}</small>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <small class="text-muted d-block">{{ $contact->created_at->format('d M') }}</small>
                                            <a href="{{ route('admin.contacts.show', $contact->id) }}" class="fs-12 text-primary">Open &rarr;</a>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item p-4 text-center text-muted">No contact inquiries yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Client Chat Messages (Table) + New Clients Row -->
        <div class="row mt-3 g-3">
            <div class="col-xl-8">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">
                            New Client Chat Messages
                            @if($unreadChatMessagesCount > 0)
                                <span class="badge bg-danger ms-1">{{ $unreadChatMessagesCount }} Unread</span>
                            @endif
                        </h5>
                        <a href="{{ route('admin.consultations.index', ['unread_chat' => 1]) }}" class="btn btn-sm btn-outline-primary">All Chats</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Client</th>
                                        <th>Service</th>
                                        <th>Message</th>
                                        <th>Time</th>
                                        <th class="text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($latestChatThreads as $thread)
                                        @php
                                            $chatMsg = $thread->latestClientMessage;
                                        @endphp
                                        <tr>
                                            <td class="ps-3">
                                                <strong>{{ $thread->name }}</strong>
                                                @if(($thread->unread_client_messages_count ?? 0) > 0)
                                                    <span class="badge bg-danger ms-1">{{ $thread->unread_client_messages_count }} New</span>
                                                @endif
                                            </td>
                                            <td>{{ $thread->service ?? '-' }}</td>
                                            <td>
                                                <span class="d-inline-block text-truncate" style="max-width: 260px;">
                                                    @if($chatMsg?->message)
                                                        {{ $chatMsg->message }}
                                                    @elseif($chatMsg?->attachment_name)
                                                        <i class="mdi mdi-paperclip"></i> {{ $chatMsg->attachment_name }}
                                                    @else
                                                        <i class="mdi mdi-paperclip"></i> Attachment shared
                                                    @endif
                                                </span>
                                            </td>
                                            <td><small class="text-muted">{{ $chatMsg?->created_at?->diffForHumans() ?? '-' }}</small></td>
                                            <td class="text-end pe-3">
                                                <a href="{{ route('admin.consultations.show', $thread->id) }}" class="btn btn-sm btn-outline-primary">Reply</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No client chat messages yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">New Clients</h5>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($latestClients as $client)
                                <li class="list-group-item p-3">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                                            <div class="avatar-sm bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                                                <span class="fw-semibold text-primary">{{ mb_strtoupper(mb_substr($client->name, 0, 1)) }}</span>
                                            </div>
                                            <div style="min-width: 0;">
                                                <h6 class="mb-0 fs-14 fw-semibold text-truncate">{{ $client->name }}</h6>
                                                <small class="text-muted d-block text-truncate">{{ $client->email }}</small>
                                            </div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <span class="badge {{ $client->is_verified ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                                {{ $client->is_verified ? 'Verified' : 'Unverified' }}
                                            </span>
                                            <small class="text-muted d-block mt-1">{{ $client->created_at->format('d M') }}</small>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item p-4 text-center text-muted">No registered clients yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row (Above Recent Consultations Table) -->
        <div class="row mt-3 g-3">
            <!-- Popular Services (Donut) -->
            <div class="col-md-12 col-xl-4">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">Consultations by Service</h5>
                        <span class="badge bg-primary-subtle text-primary">Live</span>
                    </div>
                    <div class="card-body">
                        @if($serviceBreakdown->isNotEmpty())
                            <div id="services_donut_chart" class="apex-charts"></div>
                            <div class="mt-3">
                                @foreach($serviceBreakdown as $row)
                                    @php
                                        $pct = $totalConsultations > 0 ? round(($row->total / $totalConsultations) * 100) : 0;
                                    @endphp
                                    <div class="d-flex justify-content-between align-items-center py-1 border-bottom fs-13">
                                        <span class="fw-medium text-dark text-truncate me-2">{{ $row->service_name }}</span>
                                        <span class="text-muted text-nowrap">{{ $row->total }} ({{ $pct }}%)</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center text-muted py-5">No consultation bookings recorded yet.</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Last 6 Months Activity Trend -->
            <div class="col-md-12 col-xl-8">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">6-Month Activity Trend</h5>
                        <span class="badge bg-success-subtle text-success">Bookings &bull; Veda Score &bull; Inquiries</span>
                    </div>
                    <div class="card-body">
                        <div id="activity_trend_chart" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Consultations (7 cols) + Recent Transactions (5 cols) -->
        <div class="row mt-3 g-3">
            <div class="col-xl-7">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title text-dark mb-0">Recent Consultations &amp; Payment Status</h5>
                        </div>
                        <a href="{{ route('admin.consultations.index') }}" class="btn btn-sm btn-primary">
                            View All Consultations
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Client</th>
                                        <th>Service</th>
                                        <th>Slot</th>
                                        <th>Fee / Paid</th>
                                        <th>Status</th>
                                        <th class="text-center">New Chats</th>
                                        <th class="text-end pe-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentConsultations as $item)
                                        @php
                                            $currSymbol = strtoupper((string) ($item->payment_currency ?: 'INR')) === 'USD' ? '$' : '₹';
                                            $feeDisplay = $item->paid_amount ?? $item->fee_amount;
                                        @endphp
                                        <tr>
                                            <td class="ps-3">
                                                <strong>{{ $item->name }}</strong>
                                                <small class="text-muted d-block">{{ $item->email }}</small>
                                            </td>
                                            <td>{{ $item->service }}</td>
                                            <td>
                                                <span>{{ $item->preferred_date }}</span>
                                                <small class="text-muted d-block">{{ $item->preferred_time }}</small>
                                            </td>
                                            <td>
                                                @if(($feeDisplay ?? 0) > 0)
                                                    <strong>{{ $currSymbol }}{{ number_format((float) $feeDisplay, 2) }}</strong>
                                                    <span class="badge {{ $item->payment_status === 'completed' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} d-block mt-1">
                                                        {{ $item->payment_status === 'completed' ? 'Paid' : 'Pending' }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Not set</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">{{ ucfirst($item->booking_status ?? 'pending') }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if(($item->unread_client_messages_count ?? 0) > 0)
                                                    <span class="badge rounded-pill bg-danger">{{ $item->unread_client_messages_count }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-3">
                                                <a href="{{ route('admin.consultations.show', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                                    Manage
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No consultation requests yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-5">
                <div class="card overflow-hidden h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title text-dark mb-0">Recent Transactions</h5>
                        <a href="{{ route('admin.transcations') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Client</th>
                                        <th>Amount</th>
                                        <th>Payment ID</th>
                                        <th class="text-end pe-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentTransactions as $txn)
                                        @php
                                            $txnSymbol = strtoupper((string) ($txn->payment_currency ?: 'INR')) === 'USD' ? '$' : '₹';
                                            $txnAmount = $txn->paid_amount ?? $txn->fee_amount ?? 0;
                                            $txnDate = $txn->paid_at ?? $txn->updated_at ?? $txn->created_at;
                                        @endphp
                                        <tr>
                                            <td class="ps-3">
                                                <a href="{{ route('admin.consultations.show', $txn->id) }}" class="text-dark fw-semibold">
                                                    {{ $txn->name }}
                                                </a>
                                                <small class="text-muted d-block">{{ $txn->service }}</small>
                                            </td>
                                            <td>
                                                <strong class="text-success">{{ $txnSymbol }}{{ number_format((float) $txnAmount, 2) }}</strong>
                                                <small class="text-muted d-block">{{ $txnDate?->format('d M, h:i A') }}</small>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $txn->razorpay_payment_id ?: ($txn->razorpay_order_id ?: '-') }}</small>
                                            </td>
                                            <td class="text-end pe-3">
                                                <span class="badge {{ $txn->payment_status === 'completed' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                                    {{ $txn->payment_status === 'completed' ? 'Paid' : 'Pending' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">No Razorpay transactions yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const serviceEl = document.querySelector('#services_donut_chart');
            if (serviceEl && typeof ApexCharts !== 'undefined') {
                const serviceSeries = @json($serviceBreakdown->pluck('total')->map(fn ($v) => (int) $v)->values());
                const serviceLabels = @json($serviceBreakdown->pluck('service_name')->values());

                new ApexCharts(serviceEl, {
                    series: serviceSeries,
                    labels: serviceLabels,
                    chart: { type: 'donut', height: 240 },
                    dataLabels: { enabled: false },
                    colors: ['#7168EE', '#46B277', '#E77636', '#01D4FF', '#963b68'],
                    legend: { show: false }
                }).render();
            }

            const trendEl = document.querySelector('#activity_trend_chart');
            if (trendEl && typeof ApexCharts !== 'undefined') {
                new ApexCharts(trendEl, {
                    series: [
                        { name: 'Bookings', data: @json($monthlyConsultations) },
                        { name: 'Veda Score Leads', data: @json($monthlyVedaScores) },
                        { name: 'Contact Inquiries', data: @json($monthlyContacts) }
                    ],
                    chart: { type: 'area', height: 285, toolbar: { show: false } },
                    colors: ['#7168EE', '#E77636', '#46B277'],
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    xaxis: { categories: @json($monthLabels) },
                    yaxis: { min: 0, forceNiceScale: true },
                    legend: { position: 'top', horizontalAlign: 'right' }
                }).render();
            }
        });
    </script>
@endpush
