<?php

// app/Http/Controllers/Auth/GoogleAuthController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class GoogleAuthController extends Controller
{
    public function redirect()
    {

        $scopes = ['email', 'profile'];

        return Socialite::driver('google')->scopes($scopes)->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();
        $email   = $googleUser->getEmail();
        $name    = $googleUser->getName() ?? ($googleUser->user['given_name'] ?? 'Student User');
        $avatarUrl = $googleUser->getAvatar();    // Google profile picture
        $googleId  = $googleUser->getId();
        $token     = $googleUser->token;
        $refresh   = $googleUser->refreshToken ?? null;

        if (!$email) {
            return redirect()->route('login')->withErrors('No account found with this email :', $email);
        }

        // Existing user by email?
        $user = User::where('email', $email)->first();

        // 1) Agar user hai par STUDENT nahi -> block
        if ($user && $user->role !== 'student') {
            return redirect()->route('login')->withErrors('You are not a student. ');
        }

        // 2) Avatar download (optional): local store ya URL hi rakho
        $avatarPath = $user?->avatar;

if ($avatarUrl) {
    try {
        $filename = Str::uuid() . '.jpg';
        $image = file_get_contents($avatarUrl);

        if ($image) {
            // Store inside storage/app/public/avatars/
            Storage::disk('public')->put('avatars/' . $filename, $image);

            // Publicly accessible path (after running "php artisan storage:link")
            $avatarPath = 'storage/avatars/' . $filename;
        }
    } catch (\Throwable $e) {
        // ignore avatar errors
    }
}


        // 3) Phone from People API (optional)
        $phone = $user?->phone;

        try {
            // Uncomment only if you added phone scope and enabled People API
            $resp = Http::withToken($token)->get(
                'https://people.googleapis.com/v1/people/me',
                ['phone' => 'phoneNumbers']
            );
            if ($resp->ok()) {
                $data = $resp->json();
                $phone = $data['phoneNumbers'][0]['value'] ?? $phone;
            }
        } catch (\Throwable $e) {
            // ignore phone fetch errors
        }

         



        // 4) Create/Link student user
        if (!$user) {
            $user = User::create([
                'name'            => $name,
                'email'           => $email,
                // Google password nahi deta -> random/nullable set karein
                'password'        => bcrypt(Str::random(32)),
                'role'            => 'student',
                'auth_provider'   => 'google',
                'google_id'       => $googleId,
                'status'          => 'verified',
                
                'avatar'          => $avatarPath,
                'phone'           => $phone,
                'google_token'    => $token,
                'google_refresh_token' => $refresh,
            ]);
        } else {
            // Link/Update existing student
            $user->update([
                'name'            => $user->name ?: $name,
                'auth_provider'   => 'google',
                'status'          => 'verified',
            
                'google_id'       => $user->google_id ?: $googleId,
                'avatar'          => $avatarPath ?: $user->avatar,
                'phone'           => $phone ?: $user->phone,
                'google_token'    => $token,
                'google_refresh_token' => $refresh ?? $user->google_refresh_token,
            ]);
        }


    

        // 5) Login + redirect
        Auth::login($user, remember: true);

        return redirect()->route('student.dashboard');
    }
}
