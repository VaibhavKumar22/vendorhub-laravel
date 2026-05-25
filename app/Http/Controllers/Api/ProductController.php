<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::with('vendor', 'category')->paginate(15));
    }

    public function show($id)
    {
        $product = Product::with('vendor', 'category')->findOrFail($id);
        return response()->json($product);
    }
}
