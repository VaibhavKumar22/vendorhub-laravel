@extends('layouts.main')

@section('title', 'My Wishlist')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action">
                My Orders
            </a>
            <a href="{{ route('customer.wishlist') }}" class="list-group-item list-group-item-action active bg-gradient border-0">
                My Wishlist
            </a>
            <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action">
                Edit Profile
            </a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card card-premium">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-4">My Wishlist</h3>
                @if($wishlists->count() > 0)
                    <div class="row g-4">
                        @foreach($wishlists as $wishlist)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="bg-light position-relative" style="height: 150px; overflow: hidden; border-radius: 10px 10px 0 0;">
                                        @if($wishlist->product->image)
                                            <img src="{{ asset('storage/' . $wishlist->product->image) }}" class="w-100 h-100 product-img" style="object-fit: cover;">
                                        @endif
                                        <form action="{{ route('wishlist.toggle') }}" method="POST" class="position-absolute top-0 end-0 p-2">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $wishlist->product->id }}">
                                            <button type="submit" class="btn btn-sm btn-danger rounded-circle">
                                                <i class="bi bi-heart-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-1">{{ Str::limit($wishlist->product->name, 25) }}</h6>
                                        <p class="text-success fw-bold mb-3">${{ number_format($wishlist->product->price, 2) }}</p>
                                        <a href="{{ route('product.show', $wishlist->product->slug) }}" class="btn btn-outline-primary btn-sm w-100 rounded-pill">View Details</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-heart text-muted display-1 mb-3"></i>
                        <p class="text-muted fs-5">Your wishlist is empty.</p>
                        <a href="{{ route('home') }}" class="btn btn-gradient px-4 rounded-pill">Browse Products</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
