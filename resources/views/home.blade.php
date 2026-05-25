@extends('layouts.main')

@section('content')
<!-- Hero Section -->
<div class="row align-items-center mb-5 text-white rounded-4 overflow-hidden position-relative shadow-lg" style="min-height: 400px; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%) !important;">
    <div class="col-lg-7 p-5 position-relative z-1">
        <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill shadow-sm">Welcome to VendorVerse</span>
        <h1 class="display-4 fw-bold mb-4" style="line-height: 1.2;">Discover Unique Products from Local Vendors</h1>
        <p class="fs-5 mb-4 text-white-50">Support independent sellers and find exactly what you're looking for in our global marketplace.</p>
        <div class="d-flex gap-3">
            <a href="#products" class="btn btn-light btn-lg text-primary fw-bold rounded-pill px-4 shadow-sm">Shop Now</a>
            @guest
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg fw-bold rounded-pill px-4">Become a Vendor</a>
            @endguest
        </div>
    </div>
    <div class="col-lg-5 d-none d-lg-block position-relative h-100" style="min-height: 400px;">
        <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 300px; height: 300px; top: -50px; right: -50px;"></div>
        <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 200px; height: 200px; bottom: -50px; left: 50px;"></div>
        <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center">
            <i class="bi bi-cart-check text-white opacity-25" style="font-size: 15rem; transform: rotate(-15deg);"></i>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-end mb-4 mt-5" id="products">
    <div>
        <h2 class="fw-bold mb-1">Trending Products</h2>
        <p class="text-muted mb-0">Explore our latest arrivals from top vendors.</p>
    </div>
</div>

<div class="row g-4">
    @forelse($products as $product)
        <div class="col-md-4 col-lg-3">
            <div class="card card-premium h-100 border-0 shadow-sm">
                <div class="product-img-wrapper bg-light overflow-hidden position-relative" style="height: 220px; border-radius: 15px 15px 0 0;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-100 h-100 product-img" style="object-fit: cover; transition: transform 0.4s ease;">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted bg-secondary bg-opacity-10">
                            <i class="bi bi-image text-secondary fs-1 mb-2 d-block"></i>
                        </div>
                    @endif
                    <div class="position-absolute top-0 end-0 p-2 z-2">
                        @auth
                            <form action="{{ route('wishlist.toggle') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn btn-sm btn-light rounded-circle shadow-sm text-danger" style="width: 35px; height: 35px;">
                                    <i class="bi bi-heart{{ auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? '-fill' : '' }}"></i>
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold mb-1">{{ Str::limit($product->name, 40) }}</h5>
                    <p class="text-muted small mb-2"><i class="bi bi-tag-fill text-accent me-1"></i>{{ $product->category->name ?? 'Uncategorized' }} | <i class="bi bi-shop text-primary me-1"></i>{{ $product->vendor->shop_name ?? 'Unknown' }}</p>
                    
                    @php $avgRating = $product->reviews->avg('rating'); @endphp
                    <div class="text-warning small mb-2" style="min-height: 20px;">
                        @if($avgRating)
                            <i class="bi bi-star-fill"></i> <span class="fw-bold">{{ number_format($avgRating, 1) }}</span>
                            <span class="text-muted">({{ $product->reviews->count() }})</span>
                        @else
                            <span class="text-muted"><i class="bi bi-star"></i> No ratings</span>
                        @endif
                    </div>

                    <p class="card-text mb-3 flex-grow-1 text-muted">{{ Str::limit($product->description, 60) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3">
                        <span class="fs-5 fw-bold text-success">₹{{ number_format($product->price, 2) }}</span>
                        <a href="{{ route('product.show', $product->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">View Details</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-search text-muted display-1 mb-3"></i>
            <p class="text-muted fs-4">No products found.</p>
        </div>
    @endforelse
</div>

<div class="mt-5 d-flex justify-content-center">
    {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
</div>
@endsection
