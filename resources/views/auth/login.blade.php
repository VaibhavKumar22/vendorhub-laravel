@extends('layouts.main')
@section('title', 'Login')

@section('content')
<div class="row align-items-center justify-content-center min-vh-75 py-5">
    <div class="col-lg-10">
        <div class="card card-premium overflow-hidden border-0 shadow-lg">
            <div class="row g-0">
                <!-- Left Branding Side -->
                <div class="col-md-6 bg-gradient d-none d-md-flex align-items-center justify-content-center p-5 text-white position-relative" style="background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); min-height: 500px;">
                    <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 250px; height: 250px; top: -50px; left: -50px;"></div>
                    <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 150px; height: 150px; bottom: 50px; right: -20px;"></div>
                    
                    <div class="text-center position-relative z-1">
                        <div class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow" style="width: 80px; height: 80px;">
                            <i class="bi bi-box-seam fs-1"></i>
                        </div>
                        <h2 class="fw-bold mb-3">Welcome Back!</h2>
                        <p class="fs-5 text-white-50">Log in to your VendorVerse account to discover, manage, and shop from local vendors.</p>
                    </div>
                </div>
                
                <!-- Right Form Side -->
                <div class="col-md-6 bg-white p-5 d-flex align-items-center">
                    <div class="w-100">
                        <h3 class="fw-bold mb-1">Login to your account</h3>
                        <p class="text-muted mb-4">Enter your credentials to continue.</p>
                        
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control bg-light border-0" value="{{ old('email') }}" required autofocus>
                                </div>
                                @error('email') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-semibold mb-0">Password</label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none fw-semibold">Forgot Password?</a>
                                    @endif
                                </div>
                                <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="password" id="passwordInput" class="form-control bg-light border-0" required>
                                    <button class="btn btn-light bg-light border-0 text-muted" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                @error('password') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                                <label class="form-check-label text-muted" for="remember">Remember me</label>
                            </div>

                            <button type="submit" class="btn btn-gradient btn-lg w-100 rounded-pill fw-bold shadow-sm mb-4">Login</button>
                            
                            <p class="text-center text-muted mb-0">
                                Don't have an account? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Create one</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.getElementById('togglePassword').addEventListener('click', function (e) {
        const passwordInput = document.getElementById('passwordInput');
        const icon = this.querySelector('i');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
</script>
@endsection
@endsection
