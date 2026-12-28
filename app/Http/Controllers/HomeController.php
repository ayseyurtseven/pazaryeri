<?php

namespace App\Http\Controllers;

use App\Services\StorefrontCache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(StorefrontCache $storefront): View
    {
        return view('welcome', [...$storefront->home(), 'categories' => $storefront->categoryTree()]);
    }
}
