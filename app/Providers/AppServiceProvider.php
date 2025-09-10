<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Import View facade
use App\Models\Cart; // Import Cart model
use Illuminate\Support\Facades\Session; // Import Session facade

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // View Composer for front-end layout to share cart data
        View::composer('layout.front', function ($view) { // Changed 'layouts.front' to 'front'
            $cartSessionId = Session::get('cart_session_id');
            $cartCount = 0;
            $miniCartItems = collect(); // Use a collection for consistency
            $miniCartSubtotal = 0;

            if ($cartSessionId) {
                $cartItems = Cart::where('session_id', $cartSessionId)->get();
                $cartCount = $cartItems->sum('quantity');
                $miniCartItems = $cartItems->take(3); // Get first 3 items for mini-cart
                $miniCartSubtotal = $cartItems->sum(function ($item) {
                    return $item->price * $item->quantity;
                });
            }

            $view->with([
                'cartCount' => $cartCount,
                'miniCartItems' => $miniCartItems,
                'miniCartSubtotal' => $miniCartSubtotal,
            ]);
        });
    }
}
