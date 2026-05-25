<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('product')->where('user_id', auth()->id())->latest()->get();
        // Since we are adding it to the dashboard, we need $orders variable to not break the sidebar, actually we'll pass $orders in dashboard or just split the sidebar.
        // I will just fetch $ordersCount instead if needed, but the view will be self-contained.
        return view('customer.wishlist', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $wishlist = Wishlist::where('user_id', auth()->id())->where('product_id', $request->product_id)->first();

        if ($wishlist) {
            $wishlist->delete();
            $status = 'removed';
            $message = 'Product removed from wishlist.';
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id
            ]);
            $status = 'added';
            $message = 'Product added to wishlist.';
        }

        if ($request->ajax()) {
            return response()->json(['status' => $status, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }
}
