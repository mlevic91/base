<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\LoginAttempt;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->stateless()->user();

            // Log the login attempt
            LoginAttempt::create([
                'email' => $user->getEmail(),
                'status' => 'success',
                'ip_address' => request()->ip(),
            ]);

            // Find or create the user
            $existingUser = User::where('email', $user->getEmail())->first();
            if ($existingUser) {
                Auth::login($existingUser);
            } else {
                $newUser = User::create([
                    'name' => $user->getName(),
                    'email' => $user->getEmail(),
                    'google_id' => $user->getId(),
                    'password' => bcrypt('default_password'), // You can generate a random password
                ]);
                Auth::login($newUser);
            }

            return redirect('/home');
        } catch (\Exception $e) {
            // Log the failed login attempt
            LoginAttempt::create([
                'email' => request('email'),
                'status' => 'failed',
                'ip_address' => request()->ip(),
            ]);

            return redirect('/login')->with('error', 'Something went wrong!');
        }
    }
}