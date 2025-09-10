<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController; // Import the AdminController
use App\Http\Controllers\ProductController; // Import the ProductController
use App\Http\Controllers\ShopController; // Import the new ShopController
use App\Http\Controllers\HomeController; // Import the new HomeController
use App\Http\Controllers\CartController; // Import the new CartController
use App\Http\Controllers\CheckoutController; // Import the new CheckoutController
use App\Http\Controllers\AdminOrderController; // Import the new AdminOrderController
use App\Http\Controllers\AdminCustomerController; // Import the new AdminCustomerController
use App\Http\Controllers\ContactController; // Import the new ContactController
use App\Http\Controllers\TrackingController; // Import the new TrackingController



//    Front-End Routes  //////

// Homepage Route
Route::get('/', [HomeController::class, 'index'])->name('home');
// Public Shop Routes
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product-details/{product}', [ShopController::class, 'show'])->name('shop.product_details');

// Cart Routes
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart/remove/{cartItem}', [CartController::class, 'removeFromCart'])->name('cart.remove');

// Checkout Routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/process-payment/{orderNumber}/{paymentMethod}', [CheckoutController::class, 'processPayment'])->name('checkout.process_payment'); // New route
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

// Contact Routes
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'submitForm'])->name('contact.submit');

Route::get('about', function () {
    return view('about');
});

Route::get('blog', function () {
    return view('blog');
});

// Public Order Tracking Route (NEW)
Route::get('/track', [TrackingController::class, 'index'])->name('track.order');





// Admin routes  ////


// Admin routes group
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin login routes
    Route::get('login', [AdminController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminController::class, 'login'])->name('login.submit');

    // Routes that require admin authentication
    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('logout', [AdminController::class, 'logout'])->name('logout');

        // Admin Settings Routes
        Route::get('settings', [AdminController::class, 'showSettingsForm'])->name('settings');
        Route::post('settings/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
        Route::post('settings/password', [AdminController::class, 'updatePassword'])->name('password.update');

        // Product Management Routes (Resource Controller)
        Route::resource('products', ProductController::class);

        // Admin Order Management Routes
         // Admin Order Management Routes
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update_status');
        Route::post('orders/{order}/update-shipping', [AdminOrderController::class, 'updateShipping'])->name('orders.update_shipping');
        Route::post('orders/{order}/update-note', [AdminOrderController::class, 'updateNote'])->name('orders.update_note'); // New route for note
        // You might want to add a DELETE route for orders later if needed:
         Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

        
    });
});