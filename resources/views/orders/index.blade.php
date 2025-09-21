{{-- resources/views/orders/index.blade.php --}}
@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container">
    <h2><i class="bi bi-bag-check"></i> My Orders</h2>

    @if($orders->count() > 0)
        <div class="row">
            @foreach($orders as $order)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
                                <small class="text-muted">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</small>
                            </div>
                            <div class="text-end">
                                <span class="order-status status-{{ strtolower($order->status) }}">
                                    {{ $order->status }}
                                </span>
                                <div class="price">${{ number_format($order->total_amount, 2) }}</div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6>Items ({{ $order->orderItems->count() }})</h6>
                                    <div class="row">
                                        @foreach($order->orderItems->take(3) as $item)
                                            <div class="col-md-4 mb-2">
                                                <div class="d-flex align-items-center">
                                                    @if($item->product && $item->product->image)
                                                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                             class="me-2 rounded" alt="{{ $item->product->name }}" 
                                                             style="width: 40px; height: 40px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                             style="width: 40px; height: 40px;">
                                                            <i class="bi bi-image text-muted small"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="fw-bold small">
                                                            {{ $item->product ? $item->product->name : 'Product Deleted' }}
                                                        </div>
                                                        <small class="text-muted">Qty: {{ $item->quantity }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        
                                        @if($order->orderItems->count() > 3)
                                            <div class="col-md-4">
                                                <div class="text-muted small">
                                                    +{{ $order->orderItems->count() - 3 }} more items
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm mb-2">
                                        <i class="bi bi-eye"></i> View Details
                                    </a>
                                    
                                    @if($order->isPending())
                                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('Are you sure you want to cancel this order?')">
                                                <i class="bi bi-x-circle"></i> Cancel Order
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-bag-x text-muted" style="font-size: 4rem;"></i>
            <h3 class="mt-3">No orders found</h3>
            <p class="text-muted">You haven't placed any orders yet.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="bi bi-shop"></i> Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection