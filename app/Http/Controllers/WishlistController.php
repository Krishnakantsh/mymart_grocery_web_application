<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // 1. Get Wishlist Items
    public function items(Request $request)
    {
        $wishlist = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return response()->json([
            'success' => true,
            'items'   => $wishlist
        ]);
    }

    // 2. Add to Wishlist
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer'
        ]);

        Wishlist::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $request->product_id
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Item added to wishlist'
        ]);
    }

    // 3. Remove from Wishlist
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer'
        ]);

        Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from wishlist'
        ]);
    }
}
