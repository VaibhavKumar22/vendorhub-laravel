@extends('layouts.main')

@section('title', $product->name)

@section('content')
<div class="card card-premium overflow-hidden mt-4">
    <div class="row g-0">
        <div class="col-md-5 bg-light d-flex align-items-center justify-content-center" style="min-height: 400px;">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="{{ $product->name }}">
            @else
                <span class="text-muted fs-4">No Image Available</span>
            @endif
        </div>
        <div class="col-md-7">
            <div class="card-body p-5 d-flex flex-column h-100">
                <h2 class="card-title fw-bold mb-2">{{ $product->name }}</h2>
                <h4 class="text-success fw-bold mb-4">₹{{ number_format($product->price, 2) }}</h4>
                
                <p class="mb-2"><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                <p class="mb-4"><strong>Vendor:</strong> {{ $product->vendor->shop_name ?? 'N/A' }}</p>
                
                <h5 class="fw-bold mb-2">Description</h5>
                <p class="card-text text-muted mb-4 flex-grow-1" style="line-height: 1.8;">{{ $product->description }}</p>
                
                <p class="mb-4">
                    <strong>Availability:</strong> 
                    @if($product->stock > 0)
                        <span class="badge bg-success">{{ $product->stock }} in stock</span>
                    @else
                        <span class="badge bg-danger">Out of stock</span>
                    @endif
                </p>

                <div class="d-flex align-items-center gap-3 mt-auto border-top pt-4">
                    <form action="{{ route('cart.add') }}" method="POST" class="d-flex align-items-center gap-3 m-0">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div style="width: 100px;">
                            <input type="number" name="quantity" class="form-control form-control-lg" value="1" min="1" max="{{ $product->stock }}" {{ $product->stock == 0 ? 'disabled' : '' }}>
                        </div>
                        <button type="submit" class="btn btn-gradient btn-lg px-5" {{ $product->stock == 0 ? 'disabled' : '' }}>
                            Add to Cart
                        </button>
                    </form>
                    
                    @auth
                        <form action="{{ route('wishlist.toggle') }}" method="POST" class="m-0">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-outline-danger btn-lg rounded-circle" style="width: 50px; height: 50px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-heart{{ auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-5 mb-5">
    <h3 class="fw-bold mb-4">Customer Reviews</h3>
    
    <div class="row">
        <div class="col-md-8">
            @forelse($product->reviews as $review)
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold mb-1">{{ $review->user->name }}</h6>
                            <span class="text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                @endfor
                            </span>
                        </div>
                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                        <p class="mt-2 mb-0">{{ $review->comment }}</p>
                    </div>
                </div>
            @empty
                <div class="alert alert-light text-center py-4">
                    <i class="bi bi-star text-muted fs-1 mb-2 d-block"></i>
                    No reviews yet. Be the first to review this product!
                </div>
            @endforelse
        </div>
        
        <div class="col-md-4">
            <div class="card card-premium">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Write a Review</h5>
                    @auth
                        @php
                            $hasPurchased = \App\Models\Order::where('user_id', auth()->id())
                                ->whereHas('items', function ($query) use ($product) {
                                    $query->where('product_id', $product->id);
                                })->where('status', '!=', 'cancelled')->exists();
                            
                            $hasReviewed = $product->reviews->where('user_id', auth()->id())->count() > 0;
                        @endphp
                        
                        @if($hasReviewed)
                            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success">
                                <i class="bi bi-check-circle me-1"></i> You have reviewed this product.
                            </div>
                        @elseif($hasPurchased)
                            <form action="{{ route('review.store', $product->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Rating</label>
                                    <select name="rating" class="form-select" required>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4">4 - Good</option>
                                        <option value="3">3 - Average</option>
                                        <option value="2">2 - Poor</option>
                                        <option value="1">1 - Terrible</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Comment</label>
                                    <textarea name="comment" class="form-control" rows="3" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-gradient w-100 rounded-pill">Submit Review</button>
                            </form>
                        @else
                            <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info">
                                <i class="bi bi-info-circle me-1"></i> You can only review products you have purchased.
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning">
                            Please <a href="{{ route('login') }}" class="fw-bold text-warning text-decoration-underline">login</a> to write a review.
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
