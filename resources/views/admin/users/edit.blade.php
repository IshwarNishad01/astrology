@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Edit User</h4>
                <p class="text-muted mb-0">Update user profile details</p>
            </div>

            <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                <i class="mdi mdi-arrow-left"></i> Back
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

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.users._form', ['user' => $user])
        </form>

    </div>
@endsection
