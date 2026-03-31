<?php

namespace App\Http\Controllers;

use App\Models\UserReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
        // user address 

      public function user_addresses(){
        return view('frontend.pages.dashboard_my_addresses');
    }

    // user orders

      public function user_orders(){
        return view('frontend.pages.dashboard_my_orders');
    }

    // user overview

      public function user_overview(){
        return view('frontend.pages.dashboard_my_overview');
    }

    // user rewards 

      public function user_rewards(){


        // fetch all user rewards here 

        $rewards = UserReward::where('user_id', Auth::id())->with('reward')->get();

        return view('frontend.pages.dashboard_my_rewards', compact('rewards'));
    }

    // user wallets

      public function user_wallet(){
        return view('frontend.pages.dashboard_my_wallet');
    }

    // user wishlist

      public function user_wishlist(){
        return view('frontend.pages.dashboard_my_wishlist');
    }
}
