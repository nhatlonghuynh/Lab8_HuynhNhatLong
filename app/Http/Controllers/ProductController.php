<?php

namespace App\Http\Controllers;


use App\Models\Product;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        // dd($products);
        return view('products.index', compact('products'));
    }
}
