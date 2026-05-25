@extends('layouts.main')
@section('title', 'Vendor Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Vendor Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, <span class="fw-bold">{{ auth()->user()->vendor->shop_name }}</span>!</p>
        </div>
        <a href="{{ route('vendor.orders') }}" class="btn btn-outline-primary rounded-pill fw-bold px-4">
            <i class="bi bi-box-seam me-2"></i> Manage Orders
        </a>
    </div>
</div>

<!-- Widgets Row -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden position-relative h-100">
            <div class="position-absolute end-0 bottom-0 opacity-25" style="transform: translate(20%, 20%);">
                <i class="bi bi-box-seam" style="font-size: 8rem;"></i>
            </div>
            <div class="card-body p-4 position-relative z-1">
                <h6 class="fw-bold text-white-50 text-uppercase tracking-wide mb-3">Total Products</h6>
                <h2 class="display-5 fw-bold mb-0">{{ $productsCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-secondary text-white overflow-hidden position-relative h-100">
            <div class="position-absolute end-0 bottom-0 opacity-25" style="transform: translate(20%, 20%);">
                <i class="bi bi-cart-check" style="font-size: 8rem;"></i>
            </div>
            <div class="card-body p-4 position-relative z-1">
                <h6 class="fw-bold text-white-50 text-uppercase tracking-wide mb-3">Items Ordered</h6>
                <h2 class="display-5 fw-bold mb-0">{{ $ordersCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-dark text-white overflow-hidden position-relative h-100">
            <div class="position-absolute end-0 bottom-0 opacity-25" style="transform: translate(20%, 20%);">
                <i class="bi bi-currency-rupee" style="font-size: 8rem;"></i>
            </div>
            <div class="card-body p-4 position-relative z-1">
                <h6 class="fw-bold text-white-50 text-uppercase tracking-wide mb-3">Total Revenue</h6>
                <h2 class="display-5 fw-bold text-accent mb-0">₹{{ number_format($totalRevenue, 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Chart -->
    <div class="col-lg-8">
        <div class="card card-premium h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Shop Performance Overview</h5>
                <div style="height: 300px; width: 100%; display: flex; justify-content: center;">
                    <canvas id="vendorChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Alerts -->
    <div class="col-lg-4">
        <div class="card card-premium h-100">
            <div class="card-body p-4 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Low Stock Alerts</h5>
                    <span class="badge bg-danger rounded-pill">{{ $lowStockProducts->count() }}</span>
                </div>
                
                <div class="flex-grow-1 overflow-auto" style="max-height: 300px;">
                    @forelse($lowStockProducts as $product)
                        <div class="d-flex align-items-center p-3 mb-2 rounded bg-light border-start border-danger border-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="rounded me-3 shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                            @else
                                <div class="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center me-3 text-muted shadow-sm" style="width: 45px; height: 45px;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;">{{ Str::limit($product->name, 25) }}</h6>
                                <small class="text-danger fw-bold">{{ $product->stock }} left in stock</small>
                            </div>
                            <a href="{{ route('vendor.products.edit', $product->id) }}" class="btn btn-sm btn-outline-secondary rounded-circle"><i class="bi bi-pencil"></i></a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-check-circle display-4 text-success opacity-50 mb-3 d-block"></i>
                            <p class="mb-0">All products are well stocked.</p>
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-4 pt-3 border-top text-center">
                    <a href="{{ route('vendor.products.create') }}" class="btn btn-gradient w-100 rounded-pill fw-bold">Add New Product</a>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('vendorChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Total Products', 'Items Ordered'],
            datasets: [{
                data: [{{ $productsCount }}, {{ $ordersCount }}],
                backgroundColor: [
                    '#6366F1', // Primary
                    '#8B5CF6'  // Secondary
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection
@endsection
