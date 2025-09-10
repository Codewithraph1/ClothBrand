<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // For generating session_id

class CartController extends Controller
{
    /**
     * Get or create a unique session ID for the cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    private function getCartSessionId(Request $request)
    {
        if (!$request->session()->has('cart_session_id')) {
            $request->session()->put('cart_session_id', Str::uuid()->toString());
        }
        return $request->session()->get('cart_session_id');
    }

    /**
     * Add a product to the cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'nullable|string|max:10', // Size is nullable in products table
            'quantity' => 'required|integer|min:1',
        ]);

        $productId = $request->input('product_id');
        $size = $request->input('size');
        $quantity = $request->input('quantity');

        $product = Product::findOrFail($productId);
        $sessionId = $this->getCartSessionId($request);

        // Check if the product with the same size already exists in the cart for this session
        $cartItem = Cart::where('session_id', $sessionId)
                        ->where('product_id', $productId)
                        ->where('size', $size)
                        ->first();

        if ($cartItem) {
            // Update quantity if item already exists
            $cartItem->quantity += $quantity;
            $cartItem->save();
            $message = 'Product quantity updated in cart!';
        } else {
            // Add new item to cart
            Cart::create([
                'session_id' => $sessionId,
                'product_id' => $product->id,
                'product_name' => $product->product_name,
                'size' => $size,
                'quantity' => $quantity,
                'price' => $product->price,
                'image' => $product->image,
            ]);
            $message = 'Product added to cart successfully!';
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Display the shopping cart contents.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $sessionId = $this->getCartSessionId($request);
        // Eager load the 'product' relationship to avoid N+1 query problem and ensure product data is available
        $cartItems = Cart::where('session_id', $sessionId)->with('product')->get();
        $subtotal = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        return view('cart', compact('cartItems', 'subtotal'));
    }

    /**
     * Update quantities of items in the cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
        ]);

        $sessionId = $this->getCartSessionId($request);

        foreach ($request->input('quantity') as $cartItemId => $newQuantity) {
            $cartItem = Cart::where('session_id', $sessionId)
                            ->where('id', $cartItemId)
                            ->first();

            if ($cartItem) {
                $cartItem->quantity = $newQuantity;
                $cartItem->save();
            }
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove an item from the cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cart  $cartItem
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeFromCart(Request $request, Cart $cartItem)
    {
        $sessionId = $this->getCartSessionId($request);

        // Ensure the cart item belongs to the current session before deleting
        if ($cartItem->session_id === $sessionId) {
            $cartItem->delete();
            return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
        }

        return redirect()->route('cart.index')->with('error', 'Unauthorized action.');
    }
}
