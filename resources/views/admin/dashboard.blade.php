@extends('layouts.main')
@section('title', 'Admin Dashboard')
@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action active bg-gradient border-0">Dashboard Overview</a>
            <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">Manage Users</a>
            <a href="{{ route('admin.vendors') }}" class="list-group-item list-group-item-action">Manage Vendors</a>
            <a href="{{ route('admin.products') }}" class="list-group-item list-group-item-action">Manage Products</a>
            <a href="{{ route('admin.orders') }}" class="list-group-item list-group-item-action">View All Orders</a>
        </div>
    </div>
    <div class="col-md-9">
        <h3 class="fw-bold mb-4">Admin Dashboard</h3>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card card-premium bg-primary text-white h-100">
                    <div class="card-body text-center">
                        <h2 class="fw-bold">{{ $usersCount }}</h2>
                        <p class="mb-0">Users</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-premium bg-success text-white h-100">
                    <div class="card-body text-center">
                        <h2 class="fw-bold">{{ $vendorsCount }}</h2>
                        <p class="mb-0">Vendors</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-premium bg-warning text-dark h-100">
                    <div class="card-body text-center">
                        <h2 class="fw-bold">{{ $productsCount }}</h2>
                        <p class="mb-0">Products</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card card-premium bg-info text-white h-100">
                    <div class="card-body text-center">
                        <h2 class="fw-bold">{{ $ordersCount }}</h2>
                        <p class="mb-0">Orders</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-premium mt-5">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Platform Overview</h5>
                <canvas id="adminChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('adminChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Users', 'Vendors', 'Products', 'Orders'],
            datasets: [{
                label: 'Platform Metrics',
                data: [{{ $usersCount }}, {{ $vendorsCount }}, {{ $productsCount }}, {{ $ordersCount }}],
                backgroundColor: [
                    'rgba(13, 110, 253, 0.5)',
                    'rgba(25, 135, 84, 0.5)',
                    'rgba(255, 193, 7, 0.5)',
                    'rgba(13, 202, 240, 0.5)'
                ],
                borderColor: [
                    'rgba(13, 110, 253, 1)',
                    'rgba(25, 135, 84, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(13, 202, 240, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
