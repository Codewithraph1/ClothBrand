<?php

namespace App\Http\Controllers;

use App\Models\Order; // Using Order model to derive customer data
use App\Models\OrderItem; // For statistics
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller as BaseController; // Explicitly import BaseController

class AdminCustomerController extends BaseController
{
    /**
     * Apply middleware for admin authentication.
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Display a listing of the customers.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Pagination and Sorting Parameters
        $sort = $request->input('sort', 'desc'); // Default to newest first
        $items_per_page = $request->input('per_page', 10); // Default to 10 items per page

        // --- Fetch Statistics ---
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'completed')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalItemsSold = OrderItem::sum('quantity') ?? 0;
        $totalEarnings = Order::where('status', '!=', 'cancelled')->sum('total') ?? 0;

        // --- Fetch Unique Customers (derived from orders) ---
        // We group by email to get unique customers as per the original PHP logic.
        // We select the latest created_at for each unique email to represent the registration date.
        $customersQuery = DB::table('orders')
            ->select(
                'email',
                DB::raw('MAX(id) as id'), // Get an ID for potential linking, though it's an order ID
                DB::raw('MAX(first_name) as first_name'),
                DB::raw('MAX(last_name) as last_name'),
                DB::raw('MAX(phone) as phone'),
                DB::raw('MAX(created_at) as registered_at') // Use MAX(created_at) for a 'registered date'
            )
            ->groupBy('email')
            ->orderBy('registered_at', $sort);

        $total_customers = $customersQuery->get()->count(); // Get total count before pagination

        $customers = $customersQuery->paginate($items_per_page)
                                    ->appends($request->except('page')); // Keep other query parameters on pagination links

        return view('admin.customers.index', compact(
            'customers',
            'sort',
            'items_per_page',
            'total_customers',
            'totalOrders',
            'completedOrders',
            'processingOrders',
            'pendingOrders',
            'totalItemsSold',
            'totalEarnings'
        ));
    }
}