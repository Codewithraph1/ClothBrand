<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderLog; // Assuming you have an OrderLog model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // ADDED: Import the Log facade

class TrackingController extends Controller
{
    /**
     * Display the order tracking page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $tracking_number = $request->input('tracking_number');
        $order = null;
        $order_items = collect(); // Use Laravel collection for consistency
        $order_logs = collect(); // Use Laravel collection for consistency
        $error = '';

        if (!empty($tracking_number)) {
            try {
                // Fetch order details by tracking number
                $order = Order::where('tracking_number', $tracking_number)->first();

                if ($order) {
                    // Load order items with their associated product details
                    $order_items = $order->orderItems()->with('product')->get();

                    // Fetch order logs/history
                    $order_logs = OrderLog::where('order_id', $order->id)
                                          ->orderBy('created_at', 'desc')
                                          ->get();
                } else {
                    $error = "No order found with tracking number: " . htmlspecialchars($tracking_number);
                }
            } catch (\Exception $e) {
                // Log the actual exception message for debugging
                Log::error('Error retrieving order details for tracking: ' . $e->getMessage());
                $error = "An error occurred while retrieving order details. Please try again later.";
            }
        }

        return view('tracking', compact('tracking_number', 'order', 'order_items', 'order_logs', 'error'));
    }
}
