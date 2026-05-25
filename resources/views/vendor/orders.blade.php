@extends('layouts.main')
@section('title', 'Manage Orders')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Manage Orders</h2>
            <p class="text-muted mb-0">View and fulfill orders containing your products.</p>
        </div>
        <a href="{{ route('vendor.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
        </a>
    </div>
</div>

<div class="card card-premium">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase text-muted" style="font-size: 0.8rem;">Order ID</th>
                        <th class="py-3 text-uppercase text-muted" style="font-size: 0.8rem;">Customer</th>
                        <th class="py-3 text-uppercase text-muted" style="font-size: 0.8rem;">Your Items</th>
                        <th class="py-3 text-uppercase text-muted" style="font-size: 0.8rem;">Date</th>
                        <th class="py-3 text-uppercase text-muted" style="font-size: 0.8rem;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                        {{ substr($order->user->name ?? 'U', 0, 1) }}
                                    </div>
                                    {{ $order->user->name ?? 'Unknown Customer' }}
                                </div>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach($order->items as $item)
                                        @if($item->product && $item->product->vendor_id == auth()->user()->vendor->id)
                                            <li><span class="fw-bold">{{ $item->quantity }}x</span> {{ Str::limit($item->product->name, 20) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </td>
                            <td class="text-muted small">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td class="pe-4">
                                <form action="{{ route('vendor.orders.status', $order->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()" style="min-width: 120px;">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-4 mb-3 d-block opacity-50"></i>
                                No orders received yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $orders->links('pagination::bootstrap-5') }}
</div>
@endsection
