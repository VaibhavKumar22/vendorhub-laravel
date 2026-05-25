<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $usersCount = User::count();
        $vendorsCount = Vendor::count();
        $productsCount = Product::count();
        $ordersCount = Order::count();

        return view('admin.dashboard', compact('usersCount', 'vendorsCount', 'productsCount', 'ordersCount'));
    }

    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function vendors()
    {
        $vendors = Vendor::with('user')->latest()->paginate(15);
        return view('admin.vendors', compact('vendors'));
    }

    public function products()
    {
        $products = Product::with('vendor', 'category')->latest()->paginate(15);
        return view('admin.products', compact('products'));
    }

    public function orders()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,shipped,delivered,cancelled']);
        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    public function destroyVendor(Vendor $vendor)
    {
        if ($vendor->user) {
            $vendor->user->delete();
        } else {
            $vendor->delete();
        }
        return redirect()->back()->with('success', 'Vendor removed successfully.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product removed successfully.');
    }
}
