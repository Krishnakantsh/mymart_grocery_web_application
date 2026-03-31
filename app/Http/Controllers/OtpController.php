<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class OtpController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->email;

        $otp = rand(1000, 9999);
        Session::put('email_otp', $otp);

        Mail::raw("Your OTP is: $otp", function ($message) use ($email) {
            $message->to($email)->subject('Account Verification OTP');
        });

        return response()->json([
            'success' => true,
            'message' => "OTP sent to $email",
        ]);
    }


    public function verifyOtp(Request $request)
    {
        $enteredOtp = $request->otp;

        $storedOtp = Session::get('email_otp');

        if ($enteredOtp == $storedOtp) {
            Session::put('isVerified', true); 
            Session::forget('email_otp');
            return response()->json(['success' => true, 'message' => 'Account Verified!']);
        }

        return response()->json(['success' => false, 'message' => 'Invalid OTP']);
    }
}
