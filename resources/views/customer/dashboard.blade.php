@extends('layouts.main')

@section('title', 'Customer Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        @if($orders->count() > 0)
        <div class="card card-premium mb-5">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-4">My Orders</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td class="fw-bold text-muted">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                <td class="text-success fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : 'success' }} px-3 py-2 rounded-pill">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Recommended Products Section -->
        <h3 class="fw-bold mb-4 mt-2">Recommended For You</h3>
        <div class="row g-4">
            @forelse($recommendedProducts as $product)
                <div class="col-md-4 col-lg-3">
                    <div class="card card-premium h-100 border-0 shadow-sm">
                        <div class="product-img-wrapper bg-light overflow-hidden position-relative" style="height: 180px; border-radius: 15px 15px 0 0;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-100 h-100 product-img" style="object-fit: cover; transition: transform 0.4s ease;">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 text-muted bg-secondary bg-opacity-10">
                                    <i class="bi bi-image text-secondary fs-1 mb-2 d-block"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="card-title fw-bold mb-1" style="font-size: 0.95rem;">{{ Str::limit($product->name, 35) }}</h6>
                            <p class="text-muted small mb-2"><i class="bi bi-shop text-primary me-1"></i>{{ $product->vendor->shop_name ?? 'Unknown' }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-2">
                                <span class="fw-bold text-success">₹{{ number_format($product->price, 2) }}</span>
                                <a href="{{ route('product.show', $product->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    <p>No recommendations available.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
