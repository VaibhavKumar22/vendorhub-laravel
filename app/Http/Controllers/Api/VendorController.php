<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        return response()->json(Vendor::paginate(15));
    }

    public function show($id)
    {
        $vendor = Vendor::with('products')->findOrFail($id);
        return response()->json($vendor);
    }
}
