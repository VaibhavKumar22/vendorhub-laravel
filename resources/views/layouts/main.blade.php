<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VendorVerse - @yield('title', 'Welcome')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS for Premium Design -->
    <style>
        :root {
            --primary: #6366F1;
            --secondary: #8B5CF6;
            --accent: #F59E0B;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }
        .text-secondary { color: var(--secondary) !important; }
        .bg-secondary { background-color: var(--secondary) !important; }
        .text-accent { color: var(--accent) !important; }
        
        .navbar-custom {
            background: #ffffff;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .navbar-custom .nav-link {
            color: #4b5563;
            font-weight: 500;
            transition: color 0.3s;
        }
        .navbar-custom .nav-link:hover {
            color: var(--primary);
        }
        .navbar-custom .navbar-brand {
            color: var(--primary);
        }
        
        .card-premium {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .card-premium:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .card-premium:hover .product-img {
            transform: scale(1.08);
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            color: white;
            transition: all 0.3s;
        }
        .btn-gradient:hover {
            opacity: 0.95;
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        }
        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary);
            color: white;
        }
        
        .product-img-wrapper {
            height: 250px;
            overflow: hidden;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hover-bg-light:hover { background-color: #f8f9fa; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top shadow-sm py-3">
        <div class="container align-items-center">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center me-4" href="{{ route('home') }}">
                <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 38px; height: 38px;">
                    <i class="bi bi-box-seam"></i>
                </div>
                Vendor<span class="text-secondary">Verse</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <form action="{{ route('home') }}" method="GET" class="d-flex position-relative mx-auto" style="max-width: 450px; width: 100%;" id="navSearchForm">
                    <div class="input-group">
                        <input type="text" name="search" id="navSearchInput" class="form-control bg-light border-0" placeholder="Search products..." autocomplete="off">
                        <button type="submit" class="btn btn-primary px-3 text-white">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div id="navSearchResults" class="position-absolute w-100 bg-white shadow-lg rounded mt-1 d-none" style="top: 100%; z-index: 1050; max-height: 350px; overflow-y: auto;"></div>
                </form>

                <ul class="navbar-nav ms-auto align-items-center mt-3 mt-lg-0">
                    <li class="nav-item me-2">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3 fs-5 text-dark"></i>
                            @if(session('cart') && count(session('cart')) > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                    {{ count(session('cart')) }}
                                </span>
                            @endif
                        </a>
                    </li>
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-gradient rounded-pill px-4 ms-2 text-white" href="{{ route('register') }}">Sign Up</a></li>
                    @else
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-weight: 600;">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                @if(Auth::user()->role == 'customer')
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.dashboard') }}"><i class="bi bi-box-seam me-2 text-muted"></i>My Orders</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.wishlist') }}"><i class="bi bi-heart me-2 text-muted"></i>My Wishlist</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2 text-muted"></i>Edit Profile</a></li>
                                @else
                                    <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2 text-muted"></i>Dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item py-2 text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5" style="min-height: 70vh;">
        @yield('content')
    </main>

    <footer class="bg-dark text-white py-5 mt-auto">
        <div class="container text-center">
            <h4 class="fw-bold mb-3">Vendor<span class="text-secondary">Verse</span></h4>
            <p class="text-muted mb-4">Discover unique products from local vendors around the world.</p>
            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="#" class="text-white fs-5"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white fs-5"><i class="bi bi-twitter-x"></i></a>
                <a href="#" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
            </div>
            <p class="mb-0 text-muted small">&copy; {{ date('Y') }} VendorVerse. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // SweetAlert Notifications
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif
        
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: "{{ session('error') }}",
                timer: 4000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif

        // Global Form Submission Loading Spinner
        document.querySelectorAll('form').forEach(form => {
            if(form.id === 'searchForm' || form.id === 'navSearchForm') return;
            
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                if(btn && !btn.disabled) {
                    const originalText = btn.innerHTML;
                    btn.setAttribute('data-original', originalText);
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Wait...';
                    btn.classList.add('disabled');
                }
            });
        });

        // Live Search Logic for Navbar
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('navSearchInput');
            const searchResults = document.getElementById('navSearchResults');
            let timeout = null;

            if(searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(timeout);
                    const query = this.value.trim();
                    
                    if (query.length < 2) {
                        searchResults.classList.add('d-none');
                        return;
                    }

                    timeout = setTimeout(() => {
                        fetch(`/search/live?q=${encodeURIComponent(query)}`)
                            .then(response => response.json())
                            .then(data => {
                                searchResults.innerHTML = '';
                                if (data.length > 0) {
                                    data.forEach(product => {
                                        const imgUrl = product.image ? `/storage/${product.image}` : '';
                                        const imgHtml = imgUrl ? `<img src="${imgUrl}" style="width:40px; height:40px; object-fit:cover; border-radius:5px;" class="me-2">` : '<div class="bg-light me-2 rounded d-flex align-items-center justify-content-center text-muted" style="width:40px; height:40px;"><i class="bi bi-image"></i></div>';
                                        
                                        const html = `
                                            <a href="/product/${product.slug}" class="text-decoration-none text-dark d-flex align-items-center p-2 border-bottom hover-bg-light">
                                                ${imgHtml}
                                                <div>
                                                    <div class="fw-bold" style="font-size: 0.9rem;">${product.name}</div>
                                                    <div class="text-success small fw-bold">₹${parseFloat(product.price).toFixed(2)}</div>
                                                </div>
                                            </a>
                                        `;
                                        searchResults.insertAdjacentHTML('beforeend', html);
                                    });
                                    searchResults.classList.remove('d-none');
                                } else {
                                    searchResults.innerHTML = '<div class="p-3 text-muted text-center small">No products found</div>';
                                    searchResults.classList.remove('d-none');
                                }
                            });
                    }, 300);
                });

                document.addEventListener('click', function(e) {
                    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                        searchResults.classList.add('d-none');
                    }
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
