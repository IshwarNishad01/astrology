@extends('admin.layouts.app')

@section('title', 'Quiz Results')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Quiz Results</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Contest</th>
                            <th>Category</th>
                            <th>Participants</th>
                            <th>Results</th>
                            <th>Quiz Date</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($contests as $contest)

                            <tr>

                                <td>{{ $loop->iteration + ($contests->firstItem() - 1) }}</td>

                                <td>
                                    {{ $contest->title }}
                                </td>

                                <td>
                                    {{ $contest->category->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $contest->registrations_count }}
                                </td>

                                <td>
                                    {{ $contest->results_count }}
                                </td>

                                <td>
                                    {{ $contest->quiz_start_time->format('d M Y') }}
                                </td>

                                <td>

                                    <a href="{{ route('admin.results.show',$contest->id) }}"
                                        class="btn btn-sm btn-primary">

                                        <i class="fa fa-eye"></i> View

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center">

                                    No completed contests found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $contests->links() }}

            </div>

        </div>
    </div>

</div>

@endsection