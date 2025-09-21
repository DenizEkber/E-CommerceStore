{{-- resources/views/admin/orders/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Manage Orders')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-list-check"></i> Manage Orders</h2>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0">All Orders ({{ $orders->total() }})</h5>
                </div>
                <div class="col-auto">
                    <form method="GET" class="d-flex">
                        <select class="form-select form-select-sm me-2" name="status" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <input type="text" class="form-control form-control-sm me-2" 
                               name="search" placeholder="Search orders..." 
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <span class="fw-bold">${{ number_format($order->total_amount, 2) }}</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <select class="form-select form-select-sm order-status status-{{ strtolower($order->status) }}" 
                                                    name="status" onchange="this.form.submit()">
                                                <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small><br>
                                            <small class="text-muted">{{ $order->created_at->format('g:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('orders.show', $order) }}" 
                                               class="btn btn-outline-info" title="View Details">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-list-check text-muted" style="font-size: 3rem;"></i>
                    <h4 class="mt-3">No orders found</h4>
                    <p class="text-muted">
                        @if(request()->hasAny(['status', 'search']))
                            No orders match your current filters.
                        @else
                            No orders have been placed yet.
                        @endif
                    </p>
                    @if(request()->hasAny(['status', 'search']))
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-clockwise"></i> Clear Filters
                        </a>
                    @endif
                </div>
            @endif
        </div>
        
        @if($orders->hasPages())
            <div class="card-footer">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- Quick Stats -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-clock text-warning" style="font-size: 2rem;"></i>
                    <h4 class="mt-2">
                        {{ \App\Models\Order::where('status', 'Pending')->count() }}
                    </h4>
                    <p class="text-muted mb-0">Pending Orders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                    <h4 class="mt-2">
                        {{ \App\Models\Order::where('status', 'Completed')->count() }}
                    </h4>
                    <p class="text-muted mb-0">Completed Orders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-x-circle text-danger" style="font-size: 2rem;"></i>
                    <h4 class="mt-2">
                        {{ \App\Models\Order::where('status', 'Cancelled')->count() }}
                    </h4>
                    <p class="text-muted mb-0">Cancelled Orders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-currency-dollar text-info" style="font-size: 2rem;"></i>
                    <h4 class="mt-2">
                        ${{ number_format(\App\Models\Order::where('status', 'Completed')->sum('total_amount'), 2) }}
                    </h4>
                    <p class="text-muted mb-0">Total Revenue</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit status change forms
    const statusSelects = document.querySelectorAll('select[name="status"]');
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            if (confirm('Are you sure you want to change the order status?')) {
                this.form.submit();
            } else {
                // Revert to original value if cancelled
                this.selectedIndex = Array.from(this.options).findIndex(option => 
                    option.hasAttribute('selected'));
            }
        });
    });
});
</script>
@endpush
@endsection