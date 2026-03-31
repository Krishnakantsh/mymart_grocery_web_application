<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LockController extends Controller
{
    


     public function lock(Request $request)
    {
        // Mark as locked (but keep session & auth)
        session(['locked' => true, 'locked_at' => now()]);
        return response()->json(['status' => 'locked']);
    }

    public function show(Request $request)
    {
        abort_unless(Auth::check(), 403);

        $user = Auth::user();

        return view('Admin.Pages.lock-screen', compact('user'));
    }

        public function unlock(Request $request)
    {
        $request->validate([
            'password' => ['required'],
        ]);

         $user = Auth::user();

        // Verify current user's password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Wrong password. Please try again.']);
        }

        // Unlock & continue
        session(['locked' => false]);

        // (optional) confirm password timestamp refresh (Laravel 8+):
        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->route('admin.dashboard'); 
    }

}
