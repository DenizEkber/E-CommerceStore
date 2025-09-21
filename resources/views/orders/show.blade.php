{{-- resources/views/orders/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-receipt"></i> Order Details</h2>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Orders
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Order Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
                            <p><strong>Status:</strong> 
                                <span class="order-status status-{{ strtolower($order->status) }}">
                                    {{ $order->status }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Customer:</strong> {{ $order->user->name }}</p>
                            <p><strong>Email:</strong> {{ $order->user->email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                         class="me-3 rounded" alt="{{ $item->product->name }}" 
                                                         style="width: 60px; height: 60px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                         style="width: 60px; height: 60px;">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-0">
                                                        {{ $item->product ? $item->product->name : 'Product Deleted' }}
                                                    </h6>
                                                    @if($item->product && $item->product->category)
                                                        <small class="text-muted">{{ $item->product->category->name }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="text-end">${{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Order Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    @php
                        $subtotal = $order->orderItems->sum('subtotal');
                        $tax = $subtotal * 0.08;
                        $shipping = 0; // Free shipping
                    @endphp
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax</span>
                        <span>${{ number_format($tax, 2) }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="price">${{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if($order->isPending() && (!auth()->user()->isAdmin() && $order->user_id === auth()->id()))
                <div class="card">
                    <div class="card-body">
                        <h6>Order Actions</h6>
                        <form action="{{ route('orders.cancel', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger w-100" 
                                    onclick="return confirm('Are you sure you want to cancel this order?')">
                                <i class="bi bi-x-circle"></i> Cancel Order
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Order Status Timeline -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Order Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ $order->status === 'Pending' || $order->status === 'Completed' || $order->status === 'Cancelled' ? 'active' : '' }}">
                            <i class="bi bi-circle-fill"></i>
                            <div class="timeline-content">
                                <h6>Order Placed</h6>
                                <small class="text-muted">{{ $order->created_at->format('M d, Y g:i A') }}</small>
                            </div>
                        </div>
                        
                        @if($order->status === 'Completed')
                            <div class="timeline-item active">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <div class="timeline-content">
                                    <h6>Order Completed</h6>
                                    <small class="text-muted">{{ $order->updated_at->format('M d, Y g:i A') }}</small>
                                </div>
                            </div>
                        @elseif($order->status === 'Cancelled')
                            <div class="timeline-item active">
                                <i class="bi bi-x-circle-fill text-danger"></i>
                                <div class="timeline-content">
                                    <h6>Order Cancelled</h6>
                                    <small class="text-muted">{{ $order->updated_at->format('M d, Y g:i A') }}</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.timeline {
    position: relative;
}

.timeline-item {
    display: flex;
    align-items-start;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.timeline-item.active {
    opacity: 1;
}

.timeline-item i {
    margin-right: 0.5rem;
    margin-top: 0.25rem;
}

.timeline-content h6 {
    margin-bottom: 0.25rem;
}
</style>
@endpush
@endsection