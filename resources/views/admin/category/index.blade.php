@extends('admin.layouts.app')

@section('title', 'Quiz Categories')

@section('content')

    <div class="container-fluid">

        <div class="py-3 d-flex justify-content-between align-items-center">

            <div>
                <h4 class="fs-18 fw-semibold mb-0">
                    Quiz Categories
                </h4>
            </div>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">

                <i class="mdi mdi-plus"></i> Add Category

            </button>

        </div>

        <div class="card">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle datatable">

                        <thead>

                            <tr>

                                <th width="60">#</th>

                                <th width="90">Image</th>

                                <th>Category Name</th>

                                <th width="120">Status</th>

                                <th width="180">Created At</th>

                                <th width="150" class="text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($categories as $category)
                                <tr>

                                    {{-- <td>{{ $loop->iteration }}</td> --}}
                                     <td>{{ $categories->firstItem() + $loop->index }}</td>

                                    <td>

                                        <img src="{{ custom_asset('storage/' . $category->image) }}" width="60" height="60"
                                            class="rounded">

                                    </td>

                                    <td>{{ $category->name }}</td>

                                    <td>

                                        @if ($category->status)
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

                                        {{ $category->created_at->format('d M Y') }}

                                    </td>

                                    <td class="text-center">

                                        <a href="javascript:void(0)" class="btn btn-sm btn-primary editCategoryBtn"
                                            data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                            data-status="{{ $category->status }}"
                                            data-image="{{ custom_asset('storage/' . $category->image) }}"
                                            data-update-url="{{ route('admin.category.update', $category->id) }}">

                                            <i class="mdi mdi-pencil"></i>

                                        </a>

                                        <button type="button" class="btn btn-sm btn-danger deleteBtn"
                                            data-url="{{ route('admin.category.destroy', $category->id) }}"
                                            data-name="{{ $category->name }}">

                                            <i class="mdi mdi-delete"></i>

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center">
                                        No Category Found
                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                    <div class="mt-3">
                        {{ $categories->links() }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <form id="categoryForm" action="{{ route('admin.category.store') }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    <div id="methodField"></div>
                    <div class="modal-header">

                        <h5 class="modal-title" id="categoryModalTitle">
                            Add Quiz Category
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                    </div>

                    <div class="modal-body">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Category Name <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="categoryName" name="name" class="form-control"
                                    placeholder="Enter Category Name">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Image
                                </label>

                                <input type="file" name="image" class="form-control">
                                <img id="categoryImagePreview" src="" width="80" class="rounded mt-2 d-none">

                            </div>

                            <div class="col-md-12">

                                <label class="form-label">
                                    Status
                                </label>

                                <select name="status" id="categoryStatus" class="form-select">

                                    <option value="1">
                                        Active
                                    </option>

                                    <option value="0">
                                        Inactive
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Close
                        </button>

                        <button type="submit" class="btn btn-primary" id="categorySubmitBtn">
                            Save Category
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
    {{-- 
    <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        Are you sure you want to delete <strong id="deleteCategoryName"></strong>?
                    </p>
                    <p class="text-muted mt-2 mb-0">
                        This action cannot be undone.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteCategoryForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}
    @push('scripts')
        <script>
            const categoryModalEl = document.getElementById('addCategoryModal');
            const categoryModal = bootstrap.Modal.getOrCreateInstance(categoryModalEl);

            // Add Category
            $(document).on('click', '[data-bs-target="#addCategoryModal"]', function() {
                $('#categoryForm')[0].reset();

                $('#categoryModalTitle').text('Add Quiz Category');
                $('#categorySubmitBtn').text('Save Category');

                $('#categoryForm').attr('action', "{{ route('admin.category.store') }}");
                $('#methodField').html('');

                $('#categoryName').val('');
                $('#categoryStatus').val(1);

                $('#categoryImagePreview')
                    .attr('src', '')
                    .addClass('d-none');
            });

            // Edit Category
            $(document).on('click', '.editCategoryBtn', function(e) {
                e.preventDefault();

                $('#categoryForm')[0].reset();

                $('#categoryModalTitle').text('Edit Quiz Category');
                $('#categorySubmitBtn').text('Update Category');

                $('#categoryForm').attr('action', $(this).data('update-url'));
                $('#methodField').html('<input type="hidden" name="_method" value="PUT">');

                $('#categoryName').val($(this).data('name'));
                $('#categoryStatus').val($(this).data('status'));

                $('#categoryImagePreview')
                    .attr('src', $(this).data('image'))
                    .removeClass('d-none');

                categoryModal.show();
            });
        </script>
    @endpush
@endsection
