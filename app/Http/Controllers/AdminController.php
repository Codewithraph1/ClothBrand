<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Order; // Import Order model
use App\Models\OrderItem; // Import OrderItem model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB; // Import DB facade for raw queries

class AdminController extends Controller
{
    /**
     * Show the admin login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    /**
     * Handle admin login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Display the admin dashboard with customer overview and statistics.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function dashboard(Request $request)
    {
        // Pagination and Sorting Parameters for Customers List
        $sort = $request->input('sort', 'desc'); // Default to newest first
        $items_per_page = $request->input('per_page', 10); // Default to 10 items per page

        // --- Fetch Statistics ---
        // Total Orders
        $totalOrders = Order::count();
        // Completed Orders
        $completedOrders = Order::where('status', 'completed')->count();
        // Processing Orders
        $processingOrders = Order::where('status', 'processing')->count();
        // Pending Orders
        $pendingOrders = Order::where('status', 'pending')->count();
        // Total Items Sold
        $totalItemsSold = OrderItem::sum('quantity') ?? 0; // Use ?? 0 to handle null if no items
        // Total Earnings (excluding cancelled orders)
        $totalEarnings = Order::where('status', '!=', 'cancelled')->sum('total') ?? 0;

        // --- Fetch Unique Customers (derived from orders table) ---
        // We group by email to get unique customers as per the original PHP logic.
        // We select the latest created_at for each unique email to represent a 'registered date'.
        // Note: This assumes customer data is primarily tracked via orders.
        $customersQuery = DB::table('orders')
            ->select(
                'email',
                DB::raw('MAX(id) as id'), // Get an ID for potential linking (it will be an order ID)
                DB::raw('MAX(first_name) as first_name'),
                DB::raw('MAX(last_name) as last_name'),
                DB::raw('MAX(phone) as phone'),
                DB::raw('MAX(created_at) as registered_at') // Use MAX(created_at) for a 'registered date'
            )
            ->groupBy('email')
            ->orderBy('registered_at', $sort);

        // Get total count of unique customers before applying pagination
        $total_customers = $customersQuery->get()->count();

        // Paginate the results
        $customers = $customersQuery->paginate($items_per_page)
                                    ->appends($request->except('page')); // Keep other query parameters on pagination links

        return view('admin.dashboard', compact(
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

    /**
     * Log the admin out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    /**
     * Show the admin settings form.
     *
     * @return \Illuminate\View\View
     */
    public function showSettingsForm()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.settings', compact('admin'));
    }

    /**
     * Update admin profile information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id,
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'instagram' => 'nullable|url|max:255',
            'facebook' => 'nullable|url|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
        ]);

        try {
            $admin->username = $request->username;
            $admin->email = $request->email;
            $admin->instagram = $request->instagram;
            $admin->facebook = $request->facebook;
            $admin->whatsapp = $request->whatsapp;

            if ($request->hasFile('profile_image')) {
                // Delete old image if exists
                if ($admin->profile_image && \Storage::disk('public')->exists($admin->profile_image)) {
                    \Storage::disk('public')->delete($admin->profile_image);
                }
                $admin->profile_image = $request->file('profile_image')->store('profile_images', 'public');
            }

            $admin->save();
            return redirect()->back()->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            Log::error('Admin profile update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update profile.');
        }
    }

    /**
     * Update admin password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password:admin',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $admin = Auth::guard('admin')->user();
            $admin->password = Hash::make($request->new_password);
            $admin->save();
            return redirect()->back()->with('success', 'Password updated successfully.');
        } catch (\Exception $e) {
            Log::error('Admin password update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update password.');
        }
    }
}
