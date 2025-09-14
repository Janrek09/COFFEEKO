<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return view('products');
    }

    public function getAll()
    {
        $products = Product::all();
        return response()->json($products);
    }

    // ✅ ADDED: Alias for compatibility with route using `list`
    public function list()
    {
        return $this->getAll();
    }
}
