@extends('admin.layouts.app')

@section('title', 'Blogs')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">Blogs</h4>
            <p class="text-muted mb-0">Manage your astrology articles and updates</p>
        </div>

        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
            <i class="mdi mdi-plus"></i> Add New Blog
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.blogs.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
                <select name="category_id" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>
                @if (request('category_id') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle datatable w-100">
                    <thead class="table-light">
                        <tr>
                            <th width="60">#</th>
                            <th width="80">Image</th>
                            <th>Title</th>
                            <th width="140">Category</th>
                            <th width="120">Author</th>
                            <th width="100">Status</th>
                            <th width="140">Created At</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blogs as $index => $blog)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($blog->image)
                                        <img src="{{ custom_asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" width="50" height="50" class="rounded object-fit-cover">
                                    @else
                                        <span class="badge bg-light text-muted p-2">No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $blog->title }}</div>
                                    @if ($blog->short_description)
                                        <small class="text-muted">{{ Str::limit($blog->short_description, 60) }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if ($blog->category)
                                        <span class="badge bg-primary-subtle text-primary">{{ $blog->category->name }}</span>
                                    @else
                                        <span class="text-muted fs-12">-</span>
                                    @endif
                                </td>
                                <td>{{ $blog->author ?? 'Admin' }}</td>
                                <td>
                                    @if ($blog->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $blog->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-soft-primary" title="Edit">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger" title="Delete">
                                                <i class="mdi mdi-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No blogs found matching your filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

