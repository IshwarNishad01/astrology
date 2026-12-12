@extends('admin.layouts.app')

@section('title', 'Contests')

@section('content')

    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">

            <div>
                <h4 class="fs-18 fw-semibold mb-0">
                    Contests
                </h4>
            </div>

            <a href="{{ route('admin.contest.create') }}" class="btn btn-primary">
                <i class="mdi mdi-plus"></i> Add Contest
            </a>

        </div>

        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle datatable">

                        <thead>

                            <tr>

                                <th width="50">#</th>
                                <th width="80">Banner</th>
                                <th>Contest</th>
                                <th>Category</th>
                                <th>Entry Fee</th>
                                <th>Registration</th>
                                <th>Quiz Time</th>
                                <th width="110">Participants</th>
                                <th width="100">Status</th>
                                <th width="120">Quiz</th>
                                <th width="220" class="text-center">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($contests as $contest)
                                <tr>

                                    {{-- <td>{{ $loop->iteration }}</td> --}}
                                    <td>{{ $contests->firstItem() + $loop->index }}</td>

                                    <td>

                                        <img src="{{ custom_asset('storage/' . $contest->banner) }}" width="60" height="60"
                                            class="rounded">

                                    </td>

                                    <td>

                                        <strong>{{ $contest->title }}</strong>

                                    </td>

                                    <td>

                                        {{ $contest->category->name }}

                                    </td>

                                    <td>

                                        ₹{{ number_format($contest->entry_fee, 2) }}

                                    </td>

                                    <td>

                                        <small>

                                            <strong>Start:</strong><br>

                                            {{ \Carbon\Carbon::parse($contest->registration_start)->format('d M Y h:i A') }}

                                            <hr class="my-1">

                                            <strong>End:</strong><br>

                                            {{ \Carbon\Carbon::parse($contest->registration_end)->format('d M Y h:i A') }}

                                        </small>

                                    </td>

                                    <td>

                                        <small>

                                            <strong>Start:</strong><br>

                                            {{ \Carbon\Carbon::parse($contest->quiz_start_time)->format('d M Y h:i A') }}

                                            <hr class="my-1">

                                            <strong>End:</strong><br>

                                            {{ \Carbon\Carbon::parse($contest->quiz_end_time)->format('d M Y h:i A') }}

                                        </small>

                                    </td>

                                    <td>

                                        {{ $contest->max_participants ?? 'Unlimited' }}

                                    </td>

                                    <td>

                                        @if ($contest->status)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        @if ($contest->quiz_status == 0)
                                            <span class="badge bg-warning">
                                                Pending
                                            </span>
                                        @elseif($contest->quiz_status == 1)
                                            <span class="badge bg-success">
                                                Live
                                            </span>
                                        @else
                                            <span class="badge bg-dark">
                                                Completed
                                            </span>
                                        @endif

                                    </td>

                                    <td class="text-center">
                                        {{-- 
                                        <a href="#" class="btn btn-sm btn-info" title="Questions">

                                            <i class="mdi mdi-help-circle-outline"></i>

                                        </a> --}}
                                        <a href="{{ route('admin.questions.show', $contest->id) }}"
                                            class="btn btn-sm btn-info" title="Manage Questions">

                                            <i class="mdi mdi-help-circle-outline"></i>

                                        </a>

                                        <a href="{{ route('admin.contest.edit', $contest->id) }}"
                                            class="btn btn-sm btn-primary">

                                            <i class="mdi mdi-pencil"></i>

                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger deleteBtn"
                                            data-url="{{ route('admin.contest.destroy', $contest->id) }}"
                                            data-name="{{ $contest->title }}">

                                            <i class="mdi mdi-delete"></i>

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="11" class="text-center">

                                        No Contest Found

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                    <div class="mt-3">
                        {{ $contests->links() }}
                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
