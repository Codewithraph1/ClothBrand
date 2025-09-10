<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB; // For database transactions
use Illuminate\Support\Facades\Log; // For logging errors

class CheckoutController extends Controller
{
    /**
     * Get or create a unique session ID for the cart.
     * This method is duplicated from CartController for self-containment,
     * but in a real app, you might put it in a service or trait.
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
     * Display the checkout page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        $sessionId = $this->getCartSessionId($request);
        $cartItems = Cart::where('session_id', $sessionId)->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Please add items before checking out.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // For simplicity, total is same as subtotal here.
        // In a real app, you'd calculate shipping, taxes, discounts etc.
        $total = $subtotal;

        return view('checkout', compact('cartItems', 'subtotal', 'total'));
    }

    /**
     * Process the checkout form and create an order, then initiate payment redirection.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postcode' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|in:google_pay,paystack,apple_pay',
        ]);

        $sessionId = $this->getCartSessionId($request);
        $cartItems = Cart::where('session_id', $sessionId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Cannot place an order.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });
        $total = $subtotal; // Assuming no shipping/taxes for now

        try {
            DB::beginTransaction();

            // Generate a unique order number
            $orderNumber = 'ORD-' . strtoupper(Str::random(8));
            while (Order::where('order_number', $orderNumber)->exists()) {
                $orderNumber = 'ORD-' . strtoupper(Str::random(8));
            }

            // Create the order
            $order = Order::create([
                'order_number' => $orderNumber,
                'session_id' => $sessionId,
                'email' => $request->email,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'address' => $request->address,
                'address2' => $request->address2,
                'city' => $request->city,
                'state' => $request->state,
                'postcode' => $request->postcode,
                'phone' => $request->phone,
                'payment_method' => $request->payment_method,
                'subtotal' => $subtotal,
                'total' => $total,
                'status' => 'pending', // Initial status
            ]);

            // Add order items
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'size' => $item->size,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ]);
            }

            // Clear the cart after successful order creation
            Cart::where('session_id', $sessionId)->delete();

            DB::commit();

            // Redirect to a simulated payment processing page
            return redirect()->route('checkout.process_payment', [
                'orderNumber' => $order->order_number,
                'paymentMethod' => $order->payment_method
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'There was an error processing your order. Please try again.');
        }
    }

    /**
     * Simulate redirection to a payment gateway.
     * In a real application, this would involve API calls to the payment gateway.
     *
     * @param string $orderNumber
     * @param string $paymentMethod
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function processPayment($orderNumber, $paymentMethod)
    {
        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found for payment processing.');
        }

        // Simulate payment gateway URLs
        $paymentGatewayUrls = [
            'google_pay' => 'https://pay.google.com/payments/home?order=' . $orderNumber . '&amount=' . $order->total,
            'paystack' => 'https://paystack.com/pay/' . $orderNumber . '?amount=' . ($order->total * 100), // Paystack uses kobo/cent
            'apple_pay' => 'https://apple.com/apple-pay?order=' . $orderNumber . '&amount=' . $order->total,
        ];

        $redirectUrl = $paymentGatewayUrls[$paymentMethod] ?? route('checkout.index'); // Fallback

        // In a real scenario, you'd redirect to the actual payment gateway:
        // return redirect()->away($redirectUrl);

        // For this simulation, we'll show a quick message and then redirect to success.
        // The 'simulated-payment' view will handle the meta refresh.
        return view('simulated-payment', compact('orderNumber', 'paymentMethod', 'redirectUrl'));
    }


    /**
     * Display order success page.
     *
     * @param string $orderNumber
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        // In a real scenario, you would update the order status to 'completed' or 'processing'
        // here, after receiving a successful callback from the payment gateway.
        // For this simulation, we'll just display the success page.
        if ($order->status === 'pending') {
            $order->status = 'processing'; // Or 'completed' if payment is considered instant
            $order->save();
        }

        return view('checkout-success', compact('order'));
    }
}