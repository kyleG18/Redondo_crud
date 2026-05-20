<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    public function redirectToGoogle() // Redirect to Google
    {
        return Socialite::driver('google')->redirect();
    }
    public function handleGoogleCallback() // Google callback
    {
        $googleUser = Socialite::driver('google')->user();
        $user = User::where('google_id', $googleUser->id)->first();
        // Check if user already exists
        if (!$user) {
            $existingUser = User::where('email', $googleUser->email)->first();
            // Check if email exists
            if ($existingUser) {
                $existingUser->google_id = $googleUser->id;
                $existingUser->avatar = $googleUser->avatar;
                $existingUser->save();

                Auth::login($existingUser);
                return redirect('/dashboard');
            }
            $user = User::create([ // Create new user
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'password' => bcrypt('google_login'),
            ]);
        }
        Auth::login($user);
        return redirect('/dashboard');
    }
}
