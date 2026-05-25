@extends('layouts.main')
@section('title', 'Register')

@section('content')
<div class="row align-items-center justify-content-center min-vh-75 py-4">
    <div class="col-lg-10">
        <div class="card card-premium overflow-hidden border-0 shadow-lg">
            <div class="row g-0">
                <!-- Left Branding Side -->
                <div class="col-md-5 bg-gradient d-none d-md-flex align-items-center justify-content-center p-5 text-white position-relative" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); min-height: 600px;">
                    <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 300px; height: 300px; top: -100px; left: -100px;"></div>
                    <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 200px; height: 200px; bottom: -50px; right: -50px;"></div>
                    
                    <div class="text-center position-relative z-1">
                        <div class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-plus fs-1"></i>
                        </div>
                        <h2 class="fw-bold mb-3">Join VendorVerse</h2>
                        <p class="fs-5 text-white-50">Create an account to start shopping or become a vendor and sell your own products.</p>
                    </div>
                </div>
                
                <!-- Right Form Side -->
                <div class="col-md-7 bg-white p-5 d-flex align-items-center">
                    <div class="w-100">
                        <h3 class="fw-bold mb-1">Create an Account</h3>
                        <p class="text-muted mb-4">Fill in your details to get started.</p>
                        
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                        <span class="input-group-text bg-light border-0"><i class="bi bi-person text-muted"></i></span>
                                        <input type="text" name="name" class="form-control bg-light border-0" value="{{ old('name') }}" required autofocus>
                                    </div>
                                    @error('name') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address</label>
                                    <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                        <span class="input-group-text bg-light border-0"><i class="bi bi-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control bg-light border-0" value="{{ old('email') }}" required>
                                    </div>
                                    @error('email') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">I want to register as a:</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check flex-fill bg-light p-3 rounded-3 border">
                                        <input class="form-check-input ms-1" type="radio" name="role" id="roleCustomer" value="customer" checked>
                                        <label class="form-check-label fw-semibold ms-2 d-block" for="roleCustomer">
                                            Customer
                                            <small class="d-block text-muted fw-normal mt-1" style="font-size: 0.75rem;">I want to buy products</small>
                                        </label>
                                    </div>
                                    <div class="form-check flex-fill bg-light p-3 rounded-3 border">
                                        <input class="form-check-input ms-1" type="radio" name="role" id="roleVendor" value="vendor">
                                        <label class="form-check-label fw-semibold ms-2 d-block" for="roleVendor">
                                            Vendor
                                            <small class="d-block text-muted fw-normal mt-1" style="font-size: 0.75rem;">I want to sell products</small>
                                        </label>
                                    </div>
                                </div>
                                @error('role') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password</label>
                                    <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                        <span class="input-group-text bg-light border-0"><i class="bi bi-lock text-muted"></i></span>
                                        <input type="password" name="password" id="passwordInput" class="form-control bg-light border-0" required>
                                    </div>
                                    @error('password') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Confirm Password</label>
                                    <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                        <span class="input-group-text bg-light border-0"><i class="bi bi-lock-fill text-muted"></i></span>
                                        <input type="password" name="password_confirmation" class="form-control bg-light border-0" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-gradient btn-lg w-100 rounded-pill fw-bold shadow-sm mb-4">Create Account</button>
                            
                            <p class="text-center text-muted mb-0">
                                Already have an account? <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">Log in</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
