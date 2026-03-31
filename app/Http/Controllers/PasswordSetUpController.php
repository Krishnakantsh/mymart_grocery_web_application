<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;



class PasswordSetUpController extends Controller
{
    // Step 1: Show user ID & password form
    public function showForgotPasswordForm()
    {
        return view('backend.pages.authentication.pages.forget-password');
    }

    // Step 2: Check user exists & password match
    public function checkUser(Request $request)
    {
        $request->validate([
            'unique_id' => 'required',
        ]);

        $user = User::where('unique_id', $request->unique_id)->first();



        if (!$user) {
            return back()->withErrors(['No user found with this ID']);
        }

        // Store in session
        session([
            'reset_user_id' => $user->unique_id,
            'name' => $user->name,
            'role' => $user->role,
        ]);


        if ($user->role === 'superadmin' || $user->role === 'admin') {
            return redirect()->route('reset.password');
        } elseif ($user->role === 'client') {
            return redirect()->route('reset.password');
        } elseif ($user->role === 'tutor') {
            return redirect()->route('reset.password');
        }

        return redirect()->route('student.reset.password');
    }

    // Step 3: Show new password form
    public function showResetPasswordForm()
    {
        if (!session('reset_user_id')) {
            return redirect()->route('forgot.password')->withErrors(['Session expired, please try again']);
        }

        $username = session('name');

        return view('backend.pages.authentication.pages.reset-password', compact('username'));
    }

    // Step 4: Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:8'
        ]);



        $unique_id = session('reset_user_id');


        if (!$unique_id) {
            return redirect()->route('forgot.password')->withErrors(['Session expired, please try again']);
        }

        // Find user by ID
        $user = User::where('unique_id', $unique_id)->first();


        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();

            // Clear session
            session()->forget(['reset_user_id']);

            session()->forget(['name']);

            $currentRole = session('role');

            session()->forget(['role']);

            if ($currentRole === 'admin') {

                return redirect()->route('login')->with('success', 'Password changed successfully!');
            }

            return redirect()->route('student.login')->with('success', 'Password changed successfully!');
        }

        return back()->withErrors(['Something went wrong']);
    }
}
