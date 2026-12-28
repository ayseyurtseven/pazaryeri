<?php
namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with(['variants', 'category', 'seller'])
            ->where('status', 'approved')
            ->latest()
            ->get();

        return view('welcome', compact('products'));
    }
}
