<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\UserReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RewardController extends Controller
{

        public function reveal(Request $request)
    {


        UserReward::where('id', $request->reward_id)
            ->where('user_id', Auth::id())
            ->update([
                'is_reveal' => true,
            ]);

        return response()->json(['success' => true]);
    }

    public function index()
    {
        return view('backend.pages.Rewards.addNewReward');
    }


    public function edit(Request $request)
    {
        $reward = Reward::find($request->id);

        return response()->json([
            'status' => true,
            'data' => $reward
        ]);
    }

    public function fetch()
    {
        $rewards = Reward::latest()->get();

        return response()->json([
            'status' => true,
            'rewards' => $rewards,
        ]);
    }

   public function store(Request $request)
{
    $request->validate([
        "category"          => "required|in:cashback,offer,coupon",
        "coupon_code"       => "nullable|string|max:255",
        "title"             => "nullable|string|max:255",
        "value"             => "required|numeric",
        "type"              => "required|in:points,flat,per",
        "min_order_amount"  => "nullable|numeric",
        "max_discount"      => "nullable|numeric",
        "usage_limit"       => "nullable|integer",
        "points_required"    => "nullable|integer",
        "start_date"        => "nullable|date",
        "expiry_date"       => "nullable|date",
        "image"             => "nullable|mimes:jpg,jpeg,png,webp,svg|max:2048",
    ]);

    $reward = null;
    $filename = null;

    if ($request->reward_id) {
        $reward = Reward::find($request->reward_id);
        $filename = $reward->image ?? null; // existing image by default
    }

    if ($request->hasFile('image')) {

        $image = $request->file('image');
        $newName = time().'_'.$image->getClientOriginalName();
        $path = public_path('uploads/rewards');

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        // delete old image
        if ($reward && $reward->image && file_exists(public_path($reward->image))) {
            unlink(public_path($reward->image));
        }

        $image->move($path, $newName);

        $filename = 'uploads/rewards/'.$newName;
    }

    Reward::updateOrCreate(
        ['id' => $request->reward_id],
        [
            'category'         => $request->category,
            'coupon_code'      => $request->coupon_code,
            'title'            => $request->title,
            'value'            => $request->value,
            'type'             => $request->type,
            'min_order_amount' => $request->min_order_amount,
            'max_discount'     => $request->max_discount,
            'usage_limit'      => $request->usage_limit,
            'points_required'   => $request->points_required,
            'start_date'       => $request->start_date,
            'expiry_date'      => $request->expiry_date,
            'image'            => $filename,
        ]
    );

    return response()->json([
        'status'  => true,
        'message' => 'Reward saved successfully'
    ]);
}


    public function toggleStatus(Request $request)
    {
        $reward = Reward::find($request->id);

        $reward->status = !$reward->status;
        $reward->save();

        return response()->json([
            'status' => true
        ]);
    }


    public function destroy(Request $request)
    {
        $reward = Reward::find($request->id);

        if ($reward) {

            if ($reward->image && file_exists(public_path($reward->image))) {
                unlink(public_path($reward->image));
            }

            $reward->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Reward deleted'
        ]);
    }
}
