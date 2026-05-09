<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to view cart');
        }

        $cart = auth()->user()->getOrCreateCart();
        $items = $cart->items()->with('product')->get();

        return view('cart.index', compact('cart', 'items'));
    }

    
    public function add(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add items to cart',
                'redirect' => route('login'),
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $product = Product::findOrFail($request->product_id);

            if (!$product->isInStock()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is out of stock',
                ], 422);
            }

            $cart = auth()->user()->getOrCreateCart();
            $cart->addItem($request->product_id, $request->quantity);

            return response()->json([
                'success' => true,
                'message' => 'Item added to cart',
                'cart_count' => $cart->items()->count(),
                'cart_total' => $cart->total,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    
    public function update(Request $request, $productId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        try {
            $cart = auth()->user()->getOrCreateCart();
            $cart->updateQuantity($productId, $request->quantity);

            return response()->json([
                'success' => true,
                'message' => 'Cart updated',
                'cart' => [
                    'subtotal' => $cart->subtotal,
                    'tax' => $cart->tax,
                    'total' => $cart->total,
                    'items_count' => $cart->items()->count(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    
    public function remove($productId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        try {
            $cart = auth()->user()->getOrCreateCart();
            $cart->removeItem($productId);

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart',
                'cart_count' => $cart->items()->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    
    public function clear()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        try {
            $cart = auth()->user()->getOrCreateCart();
            $cart->clear();

            return redirect()->route('cart.index')->with('success', 'Cart cleared');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    
    public function checkout()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $cart = auth()->user()->getOrCreateCart();

        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
        }

        return redirect()->route('payment.checkout', ['amount' => $cart->total]);
    }
}
