@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')

    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">

            <div>
                <h4 class="fs-18 fw-semibold mb-0">
                    Users
                </h4>
            </div>

            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="mdi mdi-plus"></i> Add User
            </a>

        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card mb-3">
            <div class="card-body py-3">
                <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
                    <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="blocked" @selected(request('status') === 'blocked')>Blocked</option>
                    </select>
                    <select name="verified" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                        <option value="">All Verification</option>
                        <option value="1" @selected(request('verified') === '1')>Verified</option>
                        <option value="0" @selected(request('verified') === '0')>Pending</option>
                    </select>
                    @if (request('status') || (request('verified') !== null && request('verified') !== ''))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle datatable">

                        <thead>

                            <tr>
                                <th width="50">#</th>
                                <th width="80">Avatar</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Gender</th>
                                <th>Location</th>
                                <th>Verified</th>
                                <th>Status</th>
                                <th width="170" class="text-center">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($users as $user)
                                <tr>

                                    {{-- <td>{{ $loop->iteration }}</td> --}}

                                    <td>{{ $loop->iteration }}</td>

                                    <td>

                                        {{-- @if ($user->avatar)
                                            <img src="{{ custom_asset('storage/' . $user->avatar) }}" width="60" height="60"
                                                class="rounded-circle border" style="object-fit: cover;">
                                        @else
                                            <img src="{{ custom_asset('admin/assets/images/users/user-22.jpg') }}" width="60"
                                                height="60" class="rounded-circle border" style="object-fit: cover;">
                                        @endif --}}
                                         @if ($user->avatar && Storage::disk('public')->exists($user->avatar))
                                            <img src="{{ Storage::url($user->avatar) }}" width="60" height="60"
                                                class="rounded-circle border" style="object-fit: cover;">
                                        @else
                                            <img src="{{ custom_asset('admin/assets/images/users/user-22.jpg') }}" width="60"
                                                height="60" class="rounded-circle border" style="object-fit: cover;">
                                        @endif

                                    </td>

                                    <td>

                                        <strong>{{ $user->name }}</strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ $user->email }}
                                        </small>

                                    </td>

                                    <td>

                                        {{ $user->phone ?? '-' }}

                                    </td>

                                    <td>

                                        {{ ucfirst($user->gender ?? '-') }}

                                    </td>

                                    <td>

                                        <small>

                                            {{ $user->city ?? '-' }}

                                            @if ($user->state)
                                                , {{ $user->state }}
                                            @endif

                                        </small>

                                    </td>

                                    <td>

                                        @if ($user->is_verified)
                                            <span class="badge bg-success">
                                                Verified
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                Pending
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        @if ($user->status)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Blocked
                                            </span>
                                        @endif

                                    </td>

                                    <td class="text-center">

                                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-info">

                                            <i class="mdi mdi-eye"></i>

                                        </a>

                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-primary">

                                            <i class="mdi mdi-pencil"></i>

                                        </a>

                                        <button type="button" class="btn btn-sm btn-danger deleteBtn"
                                            data-url="{{ route('admin.users.destroy', $user->id) }}"
                                            data-name="{{ $user->name }}">

                                            <i class="mdi mdi-delete"></i>

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9" class="text-center">
                                        No Users Found
                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection
