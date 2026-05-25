@extends('layouts.main')

@section('title', 'Shop Profile')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="{{ route('vendor.dashboard') }}" class="list-group-item list-group-item-action">
                Dashboard Overview
            </a>
            <a href="{{ route('vendor.profile') }}" class="list-group-item list-group-item-action active bg-gradient border-0">
                Shop Profile
            </a>
            <a href="{{ route('vendor.products.index') }}" class="list-group-item list-group-item-action">
                My Products
            </a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card card-premium">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-4">Edit Shop Profile</h3>
                
                <form action="{{ route('vendor.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="shop_name" class="form-label fw-bold">Shop Name</label>
                        <input type="text" class="form-control form-control-lg @error('shop_name') is-invalid @enderror" id="shop_name" name="shop_name" value="{{ old('shop_name', $vendor->shop_name ?? '') }}" required>
                        @error('shop_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Shop Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $vendor->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="address" class="form-label fw-bold">Address</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $vendor->address ?? '') }}">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-gradient btn-lg rounded-pill">Save Profile Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
