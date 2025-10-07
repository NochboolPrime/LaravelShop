<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $new = Product::where('is_new', true)->where('is_active', true)->limit(8)->get();
        $bestsellers = Product::where('is_bestseller', true)->where('is_active', true)->limit(8)->get();
        $sale = Product::where('is_sale', true)->where('is_active', true)->limit(8)->get();

        return view('home', compact('new', 'bestsellers', 'sale'));
    }
}
