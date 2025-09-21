<?php
// app/Http/Controllers/CartController.php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = $this->calculateTotal($cart);
        
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        if (!$product->isInStock()) {
            return redirect()->back()
                ->with('error', 'Product is out of stock.');
        }

        $quantity = $request->input('quantity', 1);
        
        if ($quantity > $product->stock) {
            return redirect()->back()
                ->with('error', 'Requested quantity exceeds available stock.');
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$product->id])) {
            $newQuantity = $cart[$product->id]['quantity'] + $quantity;
            
            if ($newQuantity > $product->stock) {
                return redirect()->back()
                    ->with('error', 'Cannot add more items. Stock limit reached.');
            }
            
            $cart[$product->id]['quantity'] = $newQuantity;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'quantity' => $quantity,
                'price' => $product->price,
                'image' => $product->image,
                'stock' => $product->stock,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()
            ->with('success', 'Product added to cart successfully.');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart');
        $product = Product::find($id);

        if (!$product || !isset($cart[$id])) {
            return redirect()->route('cart.index')
                ->with('error', 'Product not found in cart.');
        }

        $quantity = $request->input('quantity');
        
        if ($quantity > $product->stock) {
            return redirect()->route('cart.index')
                ->with('error', 'Requested quantity exceeds available stock.');
        }

        if ($quantity > 0) {
            $cart[$id]['quantity'] = $quantity;
        } else {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated successfully.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart');

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared successfully.');
    }

    private function calculateTotal($cart)
    {
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    public function getCartCount()
    {
        $cart = session()->get('cart', []);
        return array_sum(array_column($cart, 'quantity'));
    }
}