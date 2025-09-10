<?php


// File: routes/api.php
// ACTION: Add this route to your api.php file.

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/products/{product}', function (Product $product) {
    return response()->json($product);
});