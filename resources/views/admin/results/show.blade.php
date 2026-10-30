@extends('admin.layouts.app')

@section('title', 'Contest Results')

@section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">{{ $contest->title }}</h4>
                <small class="text-muted">
                    Contest Results
                </small>
            </div>

            <div>
                {{-- @if (!$contest->rank_generated)
                    <form action="{{ route('admin.results.generate-ranks', $contest->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-warning me-2 text-dark fw-bold">
                            <i class="ri-refresh-line"></i> Generate Ranks & Assign Prizes
                        </button>
                    </form>
                @else
                    <button class="btn btn-success me-2" disabled>
                        ✓ Ranks Generated
                    </button>
                @endif --}}

                @if ($contest->rank_generated)
                    <button class="btn btn-success me-2" disabled>
                        ✓ Ranks Generated
                    </button>
                @elseif($contest->quiz_status == 1)
                    <button class="btn btn-info me-2" disabled>
                        Quiz Live
                    </button>
                @else
                    <button class="btn btn-secondary me-2" disabled>
                        Waiting for Completion
                    </button>
                @endif

                <a href="{{ route('admin.results.index') }}" class="btn btn-secondary">
                    <i class="ri-arrow-left-line"></i> Back
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th>Rank</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Score</th>
                                <th>Prize Amount</th>
                                <th>Correct</th>
                                <th>Wrong</th>
                                <th>Unanswered</th>
                                <th>Percentage</th>
                                <th>Time Taken</th>
                                <th>Submitted</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($results as $result)
                                <tr>

                                    <td>
                                        {{ $loop->iteration + ($results->firstItem() - 1) }}
                                    </td>

                                    <td>
                                        @if ($result->rank)
                                            <span class="badge bg-success">
                                                #{{ $result->rank }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                Pending
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $result->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $result->user->email ?? '-' }}
                                    </td>

                                    <td>
                                        <strong>{{ $result->score }}</strong>
                                    </td>

                                    <td>
                                        @if ($result->prizeAssignment)
                                            <span class="badge bg-primary">
                                                &#8377;{{ number_format($result->prizeAssignment->amount, 2) }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="text-success">
                                            {{ $result->correct_answers }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="text-danger">
                                            {{ $result->wrong_answers }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $result->unanswered }}
                                    </td>

                                    <td>
                                        {{ $result->percentage }}%
                                    </td>
                                    <td>
                                        {{ gmdate('H:i:s', $result->time_taken) }}
                                    </td>
                                    <td>
                                        {{ $result->submitted_at ? $result->submitted_at->format('d M Y h:i A') : '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="12" class="text-center py-4">
                                        No Results Found.
                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $results->links() }}
                </div>

            </div>

        </div>

    </div>

@endsection
