@extends('admin.layouts.app')

@section('title', 'Contest Registrations')

@section('content')

    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">

            <div>
                <h4 class="fs-18 fw-semibold mb-0">
                    Contest Registrations
                </h4>
            </div>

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
                                <th width="120">Registrations</th>
                                <th width="100">Status</th>
                                <th width="120" class="text-center">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($contests as $contest)
                                <tr>

                                    {{-- <td>{{ $loop->iteration }}</td> --}}
                                    <td>{{ $contests->firstItem() + $loop->index }}</td>

                                    <td>

                                        <img src="{{ asset('storage/' . $contest->banner) }}" width="60" height="60"
                                            class="rounded">

                                    </td>

                                    <td>

                                        <strong>{{ $contest->title }}</strong>

                                    </td>

                                    <td>

                                        {{ $contest->category->name }}

                                    </td>

                                    <td>

                                        @if ($contest->entry_fee > 0)
                                            ₹{{ number_format($contest->entry_fee, 2) }}
                                        @else
                                            Free
                                        @endif

                                    </td>

                                    <td>

                                        <span class="badge bg-info">

                                            {{ $contest->registrations_count }}

                                        </span>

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

                                    <td class="text-center">

                                        <a href="{{ route('admin.contest-registrations.show', $contest->id) }}"
                                            class="btn btn-sm btn-info" title="View Registrations">

                                            <i class="mdi mdi-eye"></i>

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="text-center">

                                        No Contest Registrations Found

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
