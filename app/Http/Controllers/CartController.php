<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{



    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'redirect' => route('client.login'),
                'message' => 'Please login to add items to cart'
            ], 401);
        }


        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cart) {
            $cart->increment('quantity', 1);
        } else {
            $cart = Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $request->product_id,
            ]);
        }
        return response()->json([
            'success' => true,
            'message' => 'Item added to cart!',
            'cart'    => $cart
        ]);
    }


    public function update(Request $request, $id)
    {
        $cartItem = Cart::findOrFail($id);
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return response()->json(['success' => true]);
    }



    public function items()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        return response()->json([
            'success' => true,
            'items'   => $cartItems
        ]);
    }


    public function remove($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->first();

        if ($cart) {
            $cart->delete();

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Item not found'
        ], 404);
    }




public function cart_items(Request $request)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'redirect' => route('client.login'),
            'message' => 'Please login to view cart items'
        ], 401);
    }

    $cartCount = Cart::where('user_id', Auth::id())->count();


    return response()->json([
        'success' => true,
        'count'   => $cartCount
    ]);
}

}
