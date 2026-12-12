@extends('admin.layouts.app')

@section('title', 'Leaderboard')

@section('content')

<div class="container-fluid">

    <div class="py-3 d-flex justify-content-between align-items-center">

        <div>
            <h4 class="fs-18 fw-semibold mb-0">
                Leaderboard
            </h4>
        </div>

    </div>

    <div class="card">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle datatable">

                    <thead>

                        <tr>
                            <th width="70">Rank</th>
                            <th width="70">Avatar</th>
                            <th>User</th>
                            <th>Contest</th>
                            <th width="100">Score</th>
                            <th width="120">Correct</th>
                            <th width="120">Wrong</th>
                            <th width="130">Time Taken</th>
                            <th width="120">Prize</th>
                            <th width="100">Status</th>
                            <th width="80">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @for ($i = 1; $i <= 10; $i++)

                            <tr>

                                <td>
                                    <span class="badge bg-primary fs-6">
                                        #{{ $i }}
                                    </span>
                                </td>

                                <td>

                                    <img src="{{ custom_asset('admin/assets/images/users/avatar-1.jpg') }}"
                                        class="rounded-circle"
                                        width="50"
                                        height="50">

                                </td>

                                <td>

                                    <strong>User {{ $i }}</strong>

                                    <br>

                                    <small class="text-muted">
                                        user{{ $i }}@gmail.com
                                    </small>

                                </td>

                                <td>

                                    Daily Quiz Contest

                                </td>

                                <td>

                                    <span class="badge bg-success">
                                        {{ rand(80,100) }}/100
                                    </span>

                                </td>

                                <td>

                                    {{ rand(18,20) }}

                                </td>

                                <td>

                                    {{ rand(0,2) }}

                                </td>

                                <td>

                                    {{ rand(5,15) }} Min

                                </td>

                                <td>

                                    ₹{{ rand(100,1000) }}

                                </td>

                                <td>

                                    @if($i <= 3)

                                        <span class="badge bg-success">
                                            Winner
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Participant
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <a href="#" class="btn btn-sm btn-info">

                                        <i class="mdi mdi-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        @endfor

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection