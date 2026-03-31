<?php

namespace App\Http\Controllers;

use Razorpay\Api\Api;
use App\Models\Order;
use App\Models\Reward;
use App\Models\UserReward;
use Illuminate\Http\Request;

class RazorpayController extends Controller
{



    public function createRazorpayOrder(Order $order)
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));


        $razorpayOrder = $api->order->create([
            'receipt'         => 'order_' . $order->id,
            'amount'          => $order->final_amount * 100,
            'currency'        => 'INR',
            'payment_capture' => 1,
        ]);

        if ($razorpayOrder) {
            $order->tracking_id = 'MYM' . $razorpayOrder['id'];
        }
        $order->save();

        return response()->json([
            'success' => true,
            'razorpay_order_id' => $razorpayOrder['id'],
            'razorpay_key' => config('services.razorpay.key'),
            'amount' => $order->final_amount * 100,
            'currency' => 'INR',
            'order_id' => $order->id,
        ]);
    }



    public function verifyRazorpayPayment(Request $request)
    {
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        $attributes = [
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);

            $order = Order::findOrFail($request->order_id);

            $order->update([
                'payment_status' => 'paid',
                'payment_method' => 'razorpay',
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'order_status' => 'confirmed'
            ]);

            $alreadyReward = UserReward::where('order_id', $order->id)->exists();

            if (!$alreadyReward) {

                $orderAmount = $order->final_amount;

                $reward = Reward::where('status', 1)

                    ->where(function ($q) use ($orderAmount) {
                        $q->whereNull('min_order_amount')
                            ->orWhere('min_order_amount', '<=', $orderAmount);
                    })

                    ->where(function ($q) {
                        $q->whereNull('usage_limit')
                            ->orWhereRaw('usage_limit > (
                    SELECT COUNT(*) FROM user_rewards 
                    WHERE user_rewards.reward_id = rewards.id
            )');
                    })

                    ->where(function ($q) use ($order) {
                        $q->whereNull('per_user_limit')
                            ->orWhereRaw('per_user_limit > (
                SELECT COUNT(*) FROM user_rewards 
                WHERE user_rewards.reward_id = rewards.id
                AND user_rewards.user_id = ' . $order->user_id . '
        )');
                    })

                    ->orderBy('min_order_amount', 'desc')
                    ->first();


                if ($reward) {

                UserReward::create([
                    'order_id'   => $order->id,
                    'user_id'    => $order->user_id,
                    'reward_id'  => $reward->id,
                    'status'     => 'pending',
                    'expired_at' => now()->addDays(15)->toISOString()
                ]);

                }
            }

            session()->forget('isVerified');

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
