<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\WelcomeEmail;

class SocialAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return response()->json([
            'url' => Socialite::driver('google')->stateless()->redirect()->getTargetUrl()
        ]);
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            $email = strtolower(trim($googleUser->email ?? ''));
            if (empty($email)) {
                $email = $googleUser->id . '@google.com';
            }

            // If a soft-deleted account exists with this email, restore it
            User::onlyTrashed()->where('email', $email)->restore();
            $user = User::where('email', $email)->first();

            $isNewUser = false;

            if ($user) {
                // Link Google account and ensure email is marked verified
                $user->update([
                    'google_id' => $googleUser->id,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);
            } else {
                $isNewUser = true;
                $nameParts = explode(' ', $googleUser->name ?? '', 2);
                $firstname = !empty($nameParts[0]) ? $nameParts[0] : 'Client';
                $lastname = !empty($nameParts[1]) ? $nameParts[1] : 'Astrani';
                
                $user = User::create([
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'email' => $email,
                    'google_id' => $googleUser->id,
                    'email_verified_at' => now(), // Google identity is pre-verified by Google
                    'password' => null,
                ]);

                // Send official welcome email on first registration via Google
                try {
                    Mail::to($user)->send(new WelcomeEmail($user));
                } catch (\Throwable $e) {
                    Log::error('Error sending Google welcome email: ' . $e->getMessage());
                }
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            $frontendUrl = env('FRONTEND_URL', 'https://group-astrani.com');
            return redirect($frontendUrl . '/auth/callback?token=' . $token . '&is_new=' . ($isNewUser ? '1' : '0'));

        } catch (\Exception $e) {
            Log::error('Google Login Error: ' . $e->getMessage());
            $frontendUrl = env('FRONTEND_URL', 'https://group-astrani.com');
            return redirect($frontendUrl . '/login?error=google_login_failed');
        }
    }
}
