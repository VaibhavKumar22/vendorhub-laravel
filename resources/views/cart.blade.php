@extends('layouts.main')

@section('title', 'Shopping Cart')

@section('content')
<h2 class="fw-bold mb-4">Your Shopping Cart</h2>

@if(session('cart') && count(session('cart')) > 0)
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-premium mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="py-3 px-4">Product</th>
                                    <th scope="col" class="py-3">Price</th>
                                    <th scope="col" class="py-3">Quantity</th>
                                    <th scope="col" class="py-3 text-end px-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0 @endphp
                                @foreach(session('cart') as $id => $details)
                                    @php $total += $details['price'] * $details['quantity'] @endphp
                                    <tr class="border-bottom">
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded p-2 me-3" style="width: 60px; height: 60px;">
                                                    @if($details['image'])
                                                        <img src="{{ asset('storage/' . $details['image']) }}" class="img-fluid rounded h-100 object-fit-cover">
                                                    @else
                                                        <div class="text-muted small text-center mt-2">No Img</div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold">{{ $details['name'] }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">₹{{ number_format($details['price'], 2) }}</td>
                                        <td>
                                            <div class="input-group input-group-sm" style="width: 120px;">
                                                <input type="number" name="quantity" value="{{ $details['quantity'] }}" class="form-control text-center quantity-input" min="1" max="{{ \App\Models\Product::find($id)->stock ?? 10 }}">
                                            </div>
                                        </td>
                                        <td class="fw-bold text-success">₹{{ number_format($details['price'] * $details['quantity'], 2) }}</td>
                                        <td class="py-3 text-end px-4">
                                            <form action="{{ route('cart.remove') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle p-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                      <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                      <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4">
                &larr; Continue Shopping
            </a>
        </div>
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card card-premium bg-light border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-3 fs-5">
                        <span class="text-muted">Total Amount</span>
                        <strong class="text-success">₹{{ number_format($total, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="fw-bold">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-5 fw-bold">Total</span>
                        <span class="fs-5 fw-bold text-success">₹{{ number_format($total, 2) }}</span>
                    </div>
                    
                    @auth
                        <form action="{{ route('customer.checkout.store') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-gradient w-100 btn-lg rounded-pill">Proceed to Checkout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-lg rounded-pill">Login to Checkout</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@else
    <div class="text-center py-5">
        <h4 class="text-muted mb-4">Your cart is empty!</h4>
        <a href="{{ route('home') }}" class="btn btn-gradient btn-lg px-5 rounded-pill">Browse Products</a>
    </div>
@endif
@endsection
