@extends('layouts.main')
@section('title', 'Manage Products')
@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">Dashboard Overview</a>
            <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">Manage Users</a>
            <a href="{{ route('admin.vendors') }}" class="list-group-item list-group-item-action">Manage Vendors</a>
            <a href="{{ route('admin.products') }}" class="list-group-item list-group-item-action active bg-gradient border-0">Manage Products</a>
            <a href="{{ route('admin.orders') }}" class="list-group-item list-group-item-action">View All Orders</a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card card-premium">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-4">Products</h3>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Vendor</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>{{ Str::limit($product->name, 30) }}</td>
                                <td>{{ $product->vendor->shop_name ?? 'Unknown' }}</td>
                                <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                                <td>₹{{ number_format($product->price, 2) }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to completely remove this product?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
