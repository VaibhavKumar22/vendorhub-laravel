@extends('layouts.main')
@section('title', 'Manage Orders')
@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">Dashboard Overview</a>
            <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">Manage Users</a>
            <a href="{{ route('admin.vendors') }}" class="list-group-item list-group-item-action">Manage Vendors</a>
            <a href="{{ route('admin.products') }}" class="list-group-item list-group-item-action">Manage Products</a>
            <a href="{{ route('admin.orders') }}" class="list-group-item list-group-item-action active bg-gradient border-0">View All Orders</a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card card-premium">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-4">Orders</h3>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $order->user->name ?? 'Unknown' }}</td>
                                <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="d-flex">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
