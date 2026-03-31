<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{

    //. admin dashboard page
    public function index()
    {
        return view('backend.pages.index');
    }
    //. admin dashboard page
    public function login()
    {
        return view('backend.pages.authentication.pages.login');
    }

    public function userprofile()
    {

        return view('backend.pages.users.profile');
    }

    public function userstatusttoggle($id)
    {

        $user = User::findOrFail($id);

        $user->status = !$user->status;

        $user->save();

        return response()->json([

            'success' => true,

            'message' => "User status is changed !! ",

            'data'  => $user,

        ]);
    }


    public function show($id)
    {
        
        $user = User::with([
            'wishlist.product',
            'cartItems.product',
            'orders.items'
        ])->findOrFail($id);
        // return $user->cartItems[1]->product;
    
        return view('backend/pages/users/profile', compact('user'));
    }

    public function sendWishlistEmail($id)
    {
        $user = User::with('wishlist.product')->findOrFail($id);
        // Mail logic here (e.g. Mail::to($user->email)->send(new WishlistMail($user)))
        return response()->json(['message' => 'Wishlist email sent successfully!']);
    }

    public function sendCartEmail($id)
    {
        $user = User::with('cart.items.product')->findOrFail($id);
        // Mail logic here
        return response()->json(['message' => 'Cart email sent successfully!']);
    }



    //. admin dashboard page
    public function student_signup()
    {
        return view('backend.pages.authentication.pages.student-signup');
    }
    //. admin dashboard page
    public function tutor_signup()
    {
        return view('backend.pages.authentication.pages.tutor-signup');
    }
    //. admin dashboard page
    public function admin_signup()
    {
        return view('backend.pages.authentication.pages.admin-signup');
    }

    // . admin profile page

    public function admin_profile()
    {
        return view('backend.pages.profile.admin.profile');
    }

    // . admin profile setting page
    public function admin_profile_setting()
    {
        return view('backend.pages.profile.admin.profile-setting');
    }


    public function userindex()
    {
        return view('backend.pages.users.view-all');
    }

    public function getusers()
    {

        $users = User::where('role', 'client')->get();

        return response()->json([
            'success' => true,
            'data'    => $users,
        ]);
    }

    // . admin verification process page
    public function security_settings()
    {
        return view('backend.pages.profile.settings.security-setting');
    }

    // admin business settings page
    public function business_settings()
    {
        return view('backend.pages.profile.settings.business-setting');
    }

    // admin seo settings page
    public function seo_settings()
    {
        return view('backend.pages.profile.settings.seo-setting');
    }

    // admin authentication settings page
    public function authentication_settings()
    {
        return view('backend.pages.profile.settings.authentication-setting');
    }

    // admin invoice settings page
    public function invoice_settings()
    {
        return view('backend.pages.profile.settings.invoice-setting');
    }


    // admin salary settings page
    public function salary_settings()
    {
        return view('backend.pages.profile.settings.salary-setting');
    }

    // admin email settings page
    public function email_settings()
    {
        return view('backend.pages.profile.settings.system-settings.email-setting');
    }

    // admin email templates page
    public function email_templates()
    {
        return view('backend.pages.profile.settings.system-settings.email-template');
    }

    // admin approval settings page
    public function approval_settings()
    {
        return view('Admin.Pages.Profile.Settings.approval-setting');
    }

    // admin maintinance mode page
    public function maintinance_mode()
    {
        return view('backend.pages.profile.settings.system-settings.maintinance-mode');
    }

    // admin otp settings page
    public function otp_settings()
    {
        return view('backend.pages.profile.settings.system-settings.otp-setting');
    }

    // admin sms settings page
    public function sms_settings()
    {
        return view('backend.pages.profile.settings.system-settings.sms-setting');
    }

    // admin sms templates page
    public function sms_templates()
    {
        return view('backend.pages.profile.settings.system-settings.sms-template');
    }

    // admin notification settings page
    public function notification_settings()
    {
        return view('backend.pages.profile.settings.notification-settings');
    }



    public function verification_process()
    {

        return view('backend.pages.authentication.pages.verification-process');
    }
    public function verification_request()
    {

        return view('backend.pages.authentication.pages.verification-request');
    }


    public function verification_req_proceed(Request $request)
    {
        // Step 1: Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        // Step 2: Find user by email
        $user = User::where('email', $request->email)->first();

        // Step 3: If user not found or password invalid
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password.');
        }

        // Step 4: Generate OTP
        $otp = rand(1000, 9999);

        // Step 5: Save OTP and expiry
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(5),
        ]);

        // Step 6: Store email & password in session
        session([
            'verification_email' => $request->email,
            'verification_password' => $request->password,
        ]);


        // Step 6: Send OTP via email
        Mail::raw("Your verification OTP is: $otp", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Your Verification OTP');
        });

        // Step 7: Redirect to OTP page
        return redirect()->route('verification.process')
            ->with('success', 'OTP sent to your email.');
    }


    public function verification_otp(Request $request)
    {

        $otp = $request->input('digit-1') .
            $request->input('digit-2') .
            $request->input('digit-3') .
            $request->input('digit-4');


        if (!ctype_digit($otp) || strlen($otp) !== 4) {
            return back()->with('error', 'Invalid OTP format.');
        }


        $user = User::where('email', session('verification_email'))->first();

        if (!$user) {
            return back()->withErrors('User not found.');
        }


        if ($user->otp != $otp || Carbon::now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors('Invalid or expired OTP.');
        }


        $prefix = strtoupper(substr(preg_replace('/\s+/', '', $user->name), 0, 3));
        $randomNumber = rand(10000, 99999); // 5 digits
        $uniqueId = $prefix . $randomNumber . 'KST';

        $user->update([
            'otp' => null,
            'otp_expires_at' => null,
            'unique_id' => $uniqueId,
            'status' => 'verified',
        ]);

        Mail::raw("Dear {$user->name},\n\nYour OTP has been verified successfully.\nYour User ID is: {$uniqueId}", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Your User ID');
        });

        Auth::logout();


        return redirect()->route('login')->with('success', 'OTP verified successfully. Your User ID has been sent to your email.');
    }


    public function resendOtp(Request $request)
    {
        $user = User::where('email', session('verification_email'))->first();

        if (!$user) {
            return back()->withErrors('User not found.');
        }

        // Naya OTP generate
        $otp = rand(1000, 9999);

        // User ke OTP aur expiry update karna
        $user->otp = $otp;
        $user->otp_expire_at = Carbon::now()->addMinutes(5); // 5 minute validity
        $user->save();

        // Email bhejna
        Mail::raw("Your new OTP is: {$otp}. This OTP is valid for 5 minutes.", function ($message) use ($user) {
            $message->to($user->email)->subject('Your OTP Code');
        });


        return back()->with('success', 'OTP resent successfully to your email.');
    }
}
