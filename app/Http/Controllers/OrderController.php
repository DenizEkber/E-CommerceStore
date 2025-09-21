<?php
// app/Http/Controllers/OrderController.php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('orderItems.product')
            ->latest()
            ->paginate(10);
            
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Ensure user can only view their own orders (unless admin)
        if (!auth()->user()->isAdmin() && $order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access to order.');
        }

        $order->load('orderItems.product', 'user');
        
        return view('orders.show', compact('order'));
    }

    public function adminIndex(Request $request)
    {
        $query = Order::with('user', 'orderItems');
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($userQuery) use ($request) {
                      $userQuery->where('name', 'like', '%' . $request->search . '%')
                               ->orWhere('email', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        $orders = $query->latest()->paginate(15);
        
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Pending,Completed,Cancelled',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // If order is cancelled, restore product stock
        if ($request->status === 'Cancelled' && $oldStatus !== 'Cancelled') {
            foreach ($order->orderItems as $item) {
                $item->product->increment('stock', $item->quantity);
            }
        }

        return redirect()->back()
            ->with('success', 'Order status updated successfully.');
    }

    public function cancel(Order $order)
    {
        // Only allow cancellation of pending orders by the order owner
        if ($order->user_id !== auth()->id() || !$order->isPending()) {
            abort(403, 'Cannot cancel this order.');
        }

        $order->update(['status' => 'Cancelled']);

        // Restore product stock
        foreach ($order->orderItems as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        return redirect()->route('orders.index')
            ->with('success', 'Order cancelled successfully.');
    }
}