@extends('layouts.main')
@section('title', 'My Products')
@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="{{ route('vendor.dashboard') }}" class="list-group-item list-group-item-action">Dashboard Overview</a>
            <a href="{{ route('vendor.profile') }}" class="list-group-item list-group-item-action">Shop Profile</a>
            <a href="{{ route('vendor.products.index') }}" class="list-group-item list-group-item-action active bg-gradient border-0">My Products</a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">My Products</h3>
            <a href="{{ route('vendor.products.create') }}" class="btn btn-gradient rounded-pill px-4">Add New Product</a>
        </div>
        
        <div class="card card-premium">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3">Image</th>
                                <th class="py-3">Name</th>
                                <th class="py-3">Price</th>
                                <th class="py-3">Stock</th>
                                <th class="py-3 text-end px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr class="border-bottom">
                                <td class="px-4 py-3">
                                    <div class="bg-light rounded p-1" style="width: 50px; height: 50px;">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded h-100 object-fit-cover w-100">
                                        @else
                                            <div class="text-muted small text-center mt-2">-</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 fw-bold">{{ $product->name }}</td>
                                <td class="py-3 text-success fw-bold">${{ number_format($product->price, 2) }}</td>
                                <td class="py-3">
                                    @if($product->stock > 0)
                                        <span class="badge bg-success">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge bg-danger">Out of stock</span>
                                    @endif
                                </td>
                                <td class="py-3 text-end px-4">
                                    <div class="btn-group">
                                        <a href="{{ route('vendor.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="{{ route('vendor.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">You haven't added any products yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
