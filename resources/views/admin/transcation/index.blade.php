@extends('admin.layouts.app')

@section('title', 'Withdrawals')

@section('content')

<div class="container-fluid">

    <div class="py-3 d-flex justify-content-between align-items-center">

        <div>
            <h4 class="fs-18 fw-semibold mb-0">
                Users Transcations
            </h4>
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
                            <th>User</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Transcation ID</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                  
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($transcations as $index => $transcation)

                            <tr>

                                <td>{{ $loop->index +1 }}</td>

                                <td>

                                    <strong>{{ $transcation->user->name ?? 'Unknown' }}</strong>

                                    <br>

                                    <small class="text-muted">
                                        {{ $transcation->user->email ?? '' }}
                                    </small>

                                </td>

                                <td>

                                    <strong class="text-success">
                                        ₹{{ number_format($transcation->entry_fee, 2) }}
                                    </strong>

                                </td>

                                <td>

                                    <span class="badge bg-info">
                                        {{ $transcation->payment_method }}
                                    </span>

                                </td>

                                <td>

                                    <small>
                                        {{ $transcation->transaction_id }}
                                    </small>

                                </td>

                                <td>

                                    {{ $transcation->created_at->format('d M Y') }}

                                    <br>

                                    <small class="text-muted">
                                        {{ $transcation->created_at->format('h:i A') }}
                                    </small>

                                </td>

                                <td>

                                    @if($transcation->payment_status == 'cancel')

                                        <span class="badge bg-warning">
                                            Pending
                                        </span>

                                    @elseif($transcation->payment_status == 'paid')

                                        <span class="badge bg-success">
                                            Approved
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            failed
                                        </span>

                                    @endif

                                </td>

                        

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">No withdrawals requested yet.</td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="mt-3">
                    {{ $transcations->links() }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection