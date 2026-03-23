<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        $available = Product::where('is_available', 1)->count();
        $unavailable = Product::where('is_available', 0)->count();

        return view('dashboard', compact('productsCount'));
    }
}