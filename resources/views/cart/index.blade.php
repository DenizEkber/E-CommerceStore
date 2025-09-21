{{-- resources/views/cart/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container">
    <h2><i class="bi bi-cart3"></i> Shopping Cart</h2>

    @if(!empty($cart))
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cart as $id => $item)
                            <div class="row align-items-center border-bottom py-3">
                                <div class="col-md-2">
                                    @if($item['image'])
                                        <img src="{{ asset('storage/' . $item['image']) }}" 
                                             class="img-fluid rounded" alt="{{ $item['name'] }}">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 80px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <h6>{{ $item['name'] }}</h6>
                                    <p class="text-muted small mb-0">${{ number_format($item['price'], 2) }} each</p>
                                </div>
                                <div class="col-md-3">
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" 
                                               min="1" max="{{ $item['stock'] }}" class="form-control form-control-sm me-2" style="width: 80px;">
                                        <button type="submit" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-arrow-clockwise"></i>
                                        </button>
                                    </form>
                                    <small class="text-muted">Max: {{ $item['stock'] }}</small>
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="price">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                </div>
                                <div class="col-md-1 text-end">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                onclick="return confirm('Remove this item from cart?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-3">
                    <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger" 
                                onclick="return confirm('Clear entire cart?')">
                            <i class="bi bi-trash"></i> Clear Cart
                        </button>
                    </form>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-receipt"></i> Order Summary</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $subtotal = 0;
                            $itemCount = 0;
                        @endphp
                        
                        @foreach($cart as $item)
                            @php
                                $subtotal += $item['price'] * $item['quantity'];
                                $itemCount += $item['quantity'];
                            @endphp
                        @endforeach

                        <div class="d-flex justify-content-between mb-2">
                            <span>Items ({{ $itemCount }})</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span class="text-success">Free</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax</span>
                            <span>${{ number_format($subtotal * 0.08, 2) }}</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="price">${{ number_format($total + ($subtotal * 0.08), 2) }}</strong>
                        </div>

                        <div class="d-grid">
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-credit-card"></i> Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
            <h3 class="mt-3">Your cart is empty</h3>
            <p class="text-muted">Add some products to get started.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="bi bi-shop"></i> Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection