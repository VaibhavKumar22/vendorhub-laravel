<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['vendor', 'category', 'reviews']);
        
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);

        return view('home', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::with(['vendor', 'category', 'reviews.user'])->where('slug', $slug)->firstOrFail();
        return view('product', compact('product'));
    }

    public function liveSearch(Request $request)
    {
        $query = $request->get('q');
        if (!$query) return response()->json([]);

        $products = Product::where('name', 'like', "%{$query}%")
                           ->orWhere('description', 'like', "%{$query}%")
                           ->take(5)
                           ->get(['id', 'name', 'slug', 'image', 'price']);

        return response()->json($products);
    }
}
