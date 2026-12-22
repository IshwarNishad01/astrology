@extends('admin.layouts.app')

@section('title', 'Payment Transactions')

@section('content')

<div class="container-fluid">

    <div class="py-3 d-flex justify-content-between align-items-center">

        <div>
            <h4 class="fs-18 fw-semibold mb-0">
                Consultation Payment Transactions
            </h4>
        </div>

    </div>

    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.transcations') }}" class="d-flex flex-wrap gap-2 align-items-center">
                <select name="payment_status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Payment Statuses</option>
                    <option value="completed" @selected(request('payment_status') === 'completed')>Paid</option>
                    <option value="pending" @selected(request('payment_status') === 'pending')>Pending</option>
                </select>
                <select name="currency" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Currencies</option>
                    <option value="INR" @selected(strtoupper((string) request('currency')) === 'INR')>INR (₹)</option>
                    <option value="USD" @selected(strtoupper((string) request('currency')) === 'USD')>USD ($)</option>
                </select>
                @if (request('payment_status') || request('currency'))
                    <a href="{{ route('admin.transcations') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card">

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered align-middle datatable">

                    <thead>

                        <tr>
                            <th width="50">#</th>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Amount</th>
                            <th>Razorpay Payment / Order ID</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($transcations as $index => $transcation)
                            @php
                                $currencySymbol = strtoupper($transcation->payment_currency ?? 'INR') === 'USD' ? '$' : '₹';
                                $displayAmount = $transcation->paid_amount ?? $transcation->fee_amount ?? 0;
                                $displayDate = $transcation->paid_at ?? $transcation->updated_at ?? $transcation->created_at;
                            @endphp
                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $transcation->name ?? 'Unknown' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $transcation->email ?? '' }}</small>
                                </td>

                                <td>
                                    {{ $transcation->service ?? '-' }}
                                </td>

                                <td>
                                    <strong class="text-success">
                                        {{ $currencySymbol }}{{ number_format((float) $displayAmount, 2) }}
                                    </strong>
                                    @if($transcation->payment_currency)
                                        <small class="text-muted d-block">{{ $transcation->payment_currency }}</small>
                                    @endif
                                </td>

                                <td>
                                    @if($transcation->razorpay_payment_id)
                                        <small class="d-block"><strong>Pay:</strong> {{ $transcation->razorpay_payment_id }}</small>
                                    @endif
                                    @if($transcation->razorpay_order_id)
                                        <small class="text-muted d-block"><strong>Order:</strong> {{ $transcation->razorpay_order_id }}</small>
                                    @endif
                                    @if(!$transcation->razorpay_payment_id && !$transcation->razorpay_order_id)
                                        <small class="text-muted">—</small>
                                    @endif
                                </td>

                                <td>
                                    {{ $displayDate?->format('d M Y') ?? '-' }}
                                    <br>
                                    <small class="text-muted">{{ $displayDate?->format('h:i A') ?? '' }}</small>
                                </td>

                                <td>
                                    @if($transcation->payment_status === 'completed')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($transcation->payment_status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($transcation->payment_status ?? 'unknown') }}</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.consultations.show', $transcation->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">No payment transactions recorded yet.</td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection