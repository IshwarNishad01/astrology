@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')
<div class="container-fluid">
    <div class="py-3 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fs-18 fw-semibold mb-1">Products</h4>
            <p class="text-muted mb-0">Manage astrology products, gemstones, yantras and spiritual items</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="mdi mdi-plus"></i> Add New Product
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle datatable w-100">
                    <thead class="table-light">
                        <tr>
                            <th width="60">#</th>
                            <th width="75">Image</th>
                            <th>Product Name</th>
                            <th width="140">Category</th>
                            <th width="140">Price</th>
                            <th width="90">Stock</th>
                            <th width="95">Status</th>
                            <th width="120" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($product->image)
                                        <img src="{{ custom_asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="50" height="50" class="rounded object-fit-cover">
                                    @else
                                        <span class="badge bg-light text-muted p-2">No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $product->name }}</div>
                                    <small class="text-muted"><code>{{ $product->slug }}</code></small>
                                </td>
                                <td>
                                    @if ($product->category)
                                        <span class="badge bg-primary-subtle text-primary">{{ $product->category->name }}</span>
                                    @else
                                        <span class="text-muted fs-12">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">₹{{ number_format($product->price, 2) }}</span>
                                    @if ($product->mrp && $product->mrp > $product->price)
                                        <del class="text-muted ms-1 fs-12">₹{{ number_format($product->mrp, 2) }}</del>
                                    @endif
                                </td>
                                <td>
                                    @if ($product->stock > 0)
                                        <span class="badge bg-success-subtle text-success">{{ $product->stock }} in stock</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Out of stock</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($product->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-soft-primary" title="Edit">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product?');"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No products found. Click "Add New Product" above to create one.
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

