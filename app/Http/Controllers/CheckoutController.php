<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function getCartItems(Request $request)
    {
        $user = $request->user();

        $cartItems = $user->cartItems()->with('product')->get();

        $items = $cartItems->map(function ($item) {

            $price = $item->product->price ?? 0;


            $discount_price = $item->product->discount_price ?? 0;
            return [
                'id'       => $item->id,
                'name'    => $item->product->name ?? '',
                'image'    => $item->product->image,
                'price'    => $item->product->price,
                'discount_price' => $discount_price,
                'price_total' => $price * $item->quantity,
                'quantity' => $item->quantity,
                'subtotal' => $discount_price * $item->quantity,
            ];
        });

        $subtotal = $items->sum('subtotal');
        $delivery_charge = 40;
        $total = $subtotal + $delivery_charge;

        return response()->json([
            'success'         => true,
            'cartItems'       => $items,
            'price_total'     => $items->sum('price_total'),
            'subtotal'        => $subtotal,
            'delivery_charge' => $delivery_charge,
            'total'           => $total,
        ]);
    }
    public function getData(Request $request)
    {
        $user = $request->user();

        $cartItems = $user->cartItems()->with('product')->get();

        $items = $cartItems->map(function ($item) {

            $price = $item->product->price ?? 0;


            $discount_price = $item->product->discount_price ?? 0;

            return [

                'price'    => $item->product->price,
                'discount_price' => $discount_price,
                'price_total' => $price * $item->quantity,
                'quantity' => $item->quantity,
                'subtotal' => $discount_price * $item->quantity,
            ];
        });

        $subtotal = $items->sum('subtotal');
        $delivery_charge = 40;
        $total = $subtotal + $delivery_charge;

        return response()->json([
            'price_total'     => $items->sum('price_total'),
            'subtotal'        => $subtotal,
            'delivery_charge' => $delivery_charge,
            'total'           => $total,
        ]);
    }



    public function placeOrder(Request $request)
    {
        if (!session()->get('isVerified')) {
            return response()->json(['success' => false, 'message' => 'Account not verified']);
        }

        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|in:cod,wallet,razorpay,stripe'
        ]);

        $userId = Auth::user()->id;

        // 1. Get cart items
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Cart is empty']);
        }


        // 2. Calculate totals
        $total = $cartItems->sum(fn($item) => $item->product->discount_price * $item->quantity);

        $discount = 0;

        $finalAmount = $total - $discount;

        $delivery_charge = 40;

        if ($finalAmount > 1000) {
            $delivery_charge = 0;
        }

        $finalAmount += $delivery_charge;



        if ($request->payment_method === 'cod') {
            $finalAmount += 30;
        }

        // 3. If COD not allowed for > 1000
        if ($finalAmount > 1000 && $request->payment_method === 'cod') {
            return response()->json(['success' => false, 'message' => 'COD not allowed for orders above ₹1000']);
        }

        //    tracking id generate 


        // 4. Create order
        $order = Order::create([
            'user_id' => $userId,
            'total_amount' => $total,
            'cod_charge' =>  $request->payment_method === 'cod' ? 30 : 0,
            'discount_amount' => $discount,
            'delivery_charge' => $delivery_charge,
            'final_amount' => $finalAmount,
            'tracking_id' => 'MYM_' . time(),
            'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
            'payment_method' => $request->payment_method,
            'order_status' => $request->payment_method === 'cod' ? 'confirmed' : 'pending',
            'address_id' => $request->address_id,
        ]);

        // 5. Save items in order_items table (if you have one)

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'subtotal' => $item->product->discount_price * $item->quantity,
                'price' => $item->product->price,
                'discount_price' => $item->product->discount_price,
            ]);
        }

        // 6. Clear cart
        Cart::where('user_id', $userId)->delete();

        // 7. Handle payment
        if ($request->payment_method === 'razorpay') {
            return app(RazorpayController::class)->createRazorpayOrder($order);
        }


        session()->forget('isVerified');


        // COD / Wallet
        return response()->json([
            'success' => true,
            'redirect' => url('/user/orders'),
            'message' => 'Order placed successfully (COD)',
        ]);
    }
}
