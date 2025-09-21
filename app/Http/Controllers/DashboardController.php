<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return $this->adminDashboard();
        }
        
        return $this->userDashboard();
    }

    private function adminDashboard()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_revenue' => Order::where('status', 'Completed')->sum('total_amount'),
            'pending_orders' => Order::where('status', 'Pending')->count(),
            'completed_orders' => Order::where('status', 'Completed')->count(),
            'cancelled_orders' => Order::where('status', 'Cancelled')->count(),
        ];

        // Low stock products (stock <= 10)
        $lowStockProducts = Product::where('stock', '<=', 10)
            ->where('stock', '>', 0)
            ->with('category')
            ->take(10)
            ->get();

        // Out of stock products
        $outOfStockProducts = Product::where('stock', 0)
            ->with('category')
            ->take(10)
            ->get();

        // Recent orders
        $recentOrders = Order::with('user', 'orderItems')
            ->latest()
            ->take(5)
            ->get();

        // Monthly revenue chart data
        $monthlyRevenue = Order::where('status', 'Completed')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get()
            ->reverse();

        // Top selling products
        $topProducts = Product::select('products.*')
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'Completed')
            ->groupBy('products.id')
            ->orderByRaw('SUM(order_items.quantity) DESC')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'lowStockProducts',
            'outOfStockProducts',
            'recentOrders',
            'monthlyRevenue',
            'topProducts'
        ));
    }

    private function userDashboard()
    {
        $user = auth()->user();
        
        $stats = [
            'total_orders' => $user->orders()->count(),
            'pending_orders' => $user->orders()->where('status', 'Pending')->count(),
            'completed_orders' => $user->orders()->where('status', 'Completed')->count(),
            'total_spent' => $user->orders()->where('status', 'Completed')->sum('total_amount'),
        ];

        // Recent orders
        $recentOrders = $user->orders()
            ->with('orderItems.product')
            ->latest()
            ->take(5)
            ->get();

        // Featured products (random selection)
        $featuredProducts = Product::where('stock', '>', 0)
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('dashboard', compact('stats', 'recentOrders', 'featuredProducts'));
    }
}
        