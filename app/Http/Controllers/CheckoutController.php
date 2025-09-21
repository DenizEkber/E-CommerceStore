<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $total = $this->calculateTotal($cart);

        return view('checkout.index', compact('cart', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:card,paypal',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        try {
            DB::beginTransaction();

            // Verify stock availability
            foreach ($cart as $id => $item) {
                $product = Product::findOrFail($id);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product: {$product->name}");
                }
            }

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'total_amount' => $this->calculateTotal($cart),
                'status' => 'Pending',
            ]);

            // Create order items and update stock
            foreach ($cart as $id => $item) {
                $product = Product::findOrFail($id);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Update product stock
                $product->decrement('stock', $item['quantity']);
            }

            // Simulate payment processing
            if ($request->payment_method === 'paypal') {
                // PayPal simulation
                $paymentSuccess = $this->processPayPalPayment($order);
            } else {
                // Card simulation
                $paymentSuccess = $this->processCreditCardPayment($request, $order);
            }

            if ($paymentSuccess) {
                $order->update(['status' => 'Completed']);
                session()->forget('cart');
                
                DB::commit();

                return redirect()->route('orders.show', $order)
                    ->with('success', 'Order placed successfully!');
            } else {
                throw new \Exception('Payment processing failed.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('checkout.index')
                ->with('error', 'Order processing failed: ' . $e->getMessage());
        }
    }

    private function calculateTotal($cart)
    {
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    private function processCreditCardPayment(Request $request, Order $order)
    {
        // Simulate credit card processing
        // In real application, integrate with Stripe, PayPal, etc.
        
        sleep(1); // Simulate processing time
        
        // Random success/failure for demo (90% success rate)
        return rand(1, 10) <= 9;
    }

    private function processPayPalPayment(Order $order)
    {
        // Simulate PayPal processing
        // In real application, integrate with PayPal SDK
        
        sleep(2); // Simulate processing time
        
        // Random success/failure for demo (95% success rate)
        return rand(1, 20) <= 19;
    }
}