<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Routes for products
Route::prefix('products')->group(function () {
    Route::get('/', function (Request $request) {
        $query = Product::with('category');
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        return $query->paginate($request->per_page ?? 15);
    });
    
    Route::get('/{product}', function (Product $product) {
        return $product->load('category');
    });
});

// API Routes for orders (authenticated)
Route::middleware('auth:sanctum')->prefix('orders')->group(function () {
    Route::get('/', function (Request $request) {
        return $request->user()->orders()
            ->with('orderItems.product')
            ->latest()
            ->paginate($request->per_page ?? 10);
    });
    
    Route::get('/{order}', function (Order $order, Request $request) {
        if ($order->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        return $order->load('orderItems.product', 'user');
    });
});

// Admin API Routes
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/stats', function () {
        return [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_revenue' => Order::where('status', 'Completed')->sum('total_amount'),
        ];
    });
    
    Route::get('/orders', function (Request $request) {
        $query = Order::with('user', 'orderItems');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        return $query->latest()->paginate($request->per_page ?? 15);
    });
});