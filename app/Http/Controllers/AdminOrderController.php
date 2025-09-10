<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Routing\Controller as BaseController; // Explicitly import BaseController

class AdminOrderController extends BaseController // Extend BaseController directly
{
    /**
     * Apply middleware for admin authentication.
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Display a listing of the orders.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'desc');
        $items_per_page = $request->input('per_page', 10);

        $orders = Order::orderBy('created_at', $sort)
                        ->paginate($items_per_page)
                        ->appends($request->except('page')); // Keep other query parameters on pagination links

        return view('admin.orders.index', compact('orders', 'sort', 'items_per_page'));
    }

    /**
     * Display the specified order details.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Order $order)
    {
        // Load order items with their associated product details
        $order->load('orderItems.product');

        // Calculate subtotal for display
        $subtotal = $order->orderItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        return view('admin.orders.show', compact('order', 'subtotal'));
    }

    /**
     * Update the status of the specified order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        try {
            $order->status = $request->status;
            $order->save();
            return redirect()->back()->with('success', 'Order status updated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to update order status: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update order status.');
        }
    }

    /**
     * Update the shipping information (tracking number) of the specified order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateShipping(Request $request, Order $order)
    {
        $request->validate([
            'tracking_number' => 'nullable|string|max:255',
        ]);

        try {
            $order->tracking_number = $request->tracking_number;
            $order->save();
            return redirect()->back()->with('success', 'Shipping information updated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to update shipping information: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update shipping information.');
        }
    }

    /**
     * Update the customer note for the specified order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateNote(Request $request, Order $order)
    {
        $request->validate([
            'note' => 'nullable|string', // Note can be empty
        ]);

        try {
            $order->note = $request->note;
            $order->save();
            return redirect()->back()->with('success', 'Customer note updated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to update customer note: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update customer note.');
        }
    }

    /**
     * Remove the specified order from storage.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Order $order)
    {
        try {
            $order->delete();
            return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete order: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete order.');
        }
    }
}
