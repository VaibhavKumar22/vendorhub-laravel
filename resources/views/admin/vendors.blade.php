@extends('layouts.main')
@section('title', 'Manage Vendors')
@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">Dashboard Overview</a>
            <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">Manage Users</a>
            <a href="{{ route('admin.vendors') }}" class="list-group-item list-group-item-action active bg-gradient border-0">Manage Vendors</a>
            <a href="{{ route('admin.products') }}" class="list-group-item list-group-item-action">Manage Products</a>
            <a href="{{ route('admin.orders') }}" class="list-group-item list-group-item-action">View All Orders</a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card card-premium">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-4">Vendors</h3>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Shop Name</th>
                                <th>Owner</th>
                                <th>Address</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vendors as $vendor)
                            <tr>
                                <td class="fw-bold">{{ $vendor->shop_name }}</td>
                                <td>{{ $vendor->user->name ?? 'Unknown' }}</td>
                                <td>{{ Str::limit($vendor->address, 30) }}</td>
                                <td>{{ $vendor->created_at->format('M d, Y') }}</td>
                                <td>
                                    <form action="{{ route('admin.vendors.destroy', $vendor->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to completely remove this vendor and all their products?');" class="d-inline">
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
                    {{ $vendors->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
