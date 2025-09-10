<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display a listing of products for the shop page.
     * Handles pagination, sorting, and category filtering.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Pagination variables
        $items_per_page = 12; // Number of items per page

        // Sorting
        $sort = $request->input('sort', 'newest');
        $orderByColumn = 'created_at';
        $orderByDirection = 'DESC';

        switch ($sort) {
            case 'price_low':
                $orderByColumn = 'price';
                $orderByDirection = 'ASC';
                break;
            case 'price_high':
                $orderByColumn = 'price';
                $orderByDirection = 'DESC';
                break;
            case 'name':
                $orderByColumn = 'product_name';
                $orderByDirection = 'ASC';
                break;
            default:
                $orderByColumn = 'created_at';
                $orderByDirection = 'DESC';
        }

        // Category filter
        $category_filter = $request->input('category');
        $allowedCategories = ['T-shirt', 'crop-top', 'Hoodie', 'socks', 'cap', 'others'];

        $productsQuery = Product::query();

        if ($category_filter && in_array($category_filter, $allowedCategories)) {
            $productsQuery->where('category', $category_filter);
        }

        // Get products with pagination and sorting
        // Use paginate() instead of offset()->limit()->get()
        $products = $productsQuery
                        ->orderBy($orderByColumn, $orderByDirection)
                        ->paginate($items_per_page);

        // Get featured products (top products)
        $featured_products = Product::where('type', 'top product')
                                    ->orderBy('created_at', 'DESC')
                                    ->limit(3)
                                    ->get();

        return view('shop', compact(
            'products',
            'sort',
            'category_filter',
            'allowedCategories', // Pass categories to the view for sidebar
            'featured_products'
        ));
    }

    /**
     * Display the specified product details.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Product $product)
    {
        // Fetch related products (e.g., from the same category, excluding the current product)
        $related_products = Product::where('category', $product->category)
                                   ->where('id', '!=', $product->id)
                                   ->limit(4) // Fetch up to 4 related products
                                   ->get();

        return view('product-details', compact('product', 'related_products'));
    }
}
