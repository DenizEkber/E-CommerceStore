{{-- resources/views/products/show.blade.php --}}
@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Shop</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     class="img-fluid rounded" alt="{{ $product->name }}">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                    <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                </div>
            @endif
        </div>

        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            <p class="text-muted"><i class="bi bi-tag"></i> {{ $product->category->name }}</p>
            
            <div class="my-3">
                @if($product->stock > 10)
                    <span class="badge bg-success fs-6">In Stock ({{ $product->stock }} available)</span>
                @elseif($product->stock > 0)
                    <span class="badge bg-warning fs-6 stock-low">Low Stock ({{ $product->stock }} available)</span>
                @else
                    <span class="badge bg-danger fs-6 stock-out">Out of Stock</span>
                @endif
            </div>

            <h2 class="price">${{ number_format($product->price, 2) }}</h2>

            <div class="my-4">
                <h5>Description</h5>
                <p>{{ $product->description }}</p>
            </div>

            @auth
                @if($product->isInStock())
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-auto">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   value="1" min="1" max="{{ $product->stock }}" style="width: 80px;">
                        </div>
                        <div class="col-auto d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </form>
                @else
                    <button class="btn btn-secondary btn-lg" disabled>
                        <i class="bi bi-x-circle"></i> Out of Stock
                    </button>
                @endif
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> 
                    <a href="{{ route('login') }}" class="alert-link">Login</a> to purchase this product.
                </div>
            @endauth

            <div class="mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Shop
                </a>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <div class="mt-5">
        <h3>Related Products</h3>
        <div class="row">
            @php
                $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
                    ->where('id', '!=', $product->id)
                    ->where('stock', '>', 0)
                    ->take(4)
                    ->get();
            @endphp

            @forelse($relatedProducts as $related)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card product-card h-100">
                        @if($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" 
                                 class="card-img-top" alt="{{ $related->name }}" style="height: 150px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 150px;">
                                <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">{{ $related->name }}</h6>
                            <p class="card-text small flex-grow-1">{{ Str::limit($related->description, 60) }}</p>
                            <div class="mt-auto">
                                <div class="price mb-2">${{ number_format($related->price, 2) }}</div>
                                <a href="{{ route('products.show', $related) }}" class="btn btn-outline-primary btn-sm w-100">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">No related products found.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection