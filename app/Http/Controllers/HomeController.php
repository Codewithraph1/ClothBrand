<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage with latest and all products.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch latest products (type = 'latest update')
        $latestProducts = Product::where('type', 'latest update')
                                 ->orderBy('created_at', 'DESC')
                                 ->limit(4)
                                 ->get();

        // Fetch all products
        $allProducts = Product::orderBy('created_at', 'DESC')->get();

        return view('index', compact('latestProducts', 'allProducts'));
    }
}
