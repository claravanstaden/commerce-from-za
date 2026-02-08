<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with products.
     */
    public function index(Request $request)
    {
        $products = Product::active()
            ->inStock()
            ->with('category')
            ->latest()
            ->paginate(12);

        return view('home', compact('products'));
    }
}
