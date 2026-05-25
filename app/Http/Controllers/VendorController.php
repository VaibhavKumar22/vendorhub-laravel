<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function dashboard()
    {
        $vendor = auth()->user()->vendor;
        if (!$vendor) {
            return redirect()->route('vendor.profile')->with('error', 'Please complete your shop profile first.');
        }

        $productsCount = \App\Models\Product::where('vendor_id', $vendor->id)->count();
        $ordersCount = \App\Models\OrderItem::whereHas('product', function ($query) use ($vendor) {
            $query->where('vendor_id', $vendor->id);
        })->count();

        // Calculate total revenue
        $totalRevenue = \App\Models\OrderItem::whereHas('product', function ($query) use ($vendor) {
            $query->where('vendor_id', $vendor->id);
        })->sum('price');

        // Low stock products (e.g., stock < 5)
        $lowStockProducts = \App\Models\Product::where('vendor_id', $vendor->id)
                                   ->where('stock', '<', 5)
                                   ->get();

        return view('vendor.dashboard', compact('productsCount', 'ordersCount', 'totalRevenue', 'lowStockProducts'));
    }

    public function orders()
    {
        $vendor = auth()->user()->vendor;
        if (!$vendor) return redirect()->route('vendor.profile')->with('error', 'Please complete your shop profile first.');

        $orders = \App\Models\Order::with(['user', 'items.product'])
            ->whereHas('items.product', function ($query) use ($vendor) {
                $query->where('vendor_id', $vendor->id);
            })
            ->latest()
            ->paginate(15);

        return view('vendor.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, \App\Models\Order $order)
    {
        $vendor = auth()->user()->vendor;
        $hasProduct = $order->items()->whereHas('product', function($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id);
        })->exists();

        if (!$hasProduct) abort(403);

        $request->validate(['status' => 'required|in:pending,shipped,delivered,cancelled']);
        $order->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    public function profile()
    {
        $vendor = auth()->user()->vendor;
        return view('vendor.profile', compact('vendor'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string'
        ]);

        $vendor = auth()->user()->vendor;
        if(!$vendor) {
            $vendor = new Vendor();
            $vendor->user_id = auth()->id();
        }
        
        $vendor->shop_name = $request->shop_name;
        $vendor->description = $request->description;
        $vendor->address = $request->address;
        $vendor->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
