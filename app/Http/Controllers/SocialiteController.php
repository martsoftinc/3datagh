<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

   public function handleGoogleCallback()
{
    try {
        // Log that we're starting
        \Log::info('=== STARTING GOOGLE CALLBACK ===');
        
        // Get the Google user
        $googleUser = Socialite::driver('google')->user();
        
        // Log all Google user data
        \Log::info('Google User Data:', [
            'id' => $googleUser->getId(),
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'avatar' => $googleUser->getAvatar(),
            'raw' => $googleUser->getRaw(),
        ]);
        
        // Check if we have email
        if (!$googleUser->getEmail()) {
            \Log::error('No email received from Google');
            return redirect()->route('login')->with('error', 'No email received from Google. Please make sure your Google account has an email.');
        }
        
        // Check if user exists
        $existingUser = User::where('email', $googleUser->getEmail())->first();
        \Log::info('User exists check:', ['exists' => $existingUser ? 'Yes' : 'No']);
        
                    if ($existingUser) {
                    \Log::info('Updating existing user: ' . $existingUser->id);
                    $existingUser->update([
                        'provider_name' => 'google',
                        'provider_id' => $googleUser->getId(),
                        'avatar' => $googleUser->getAvatar(),
                    ]);
                    
                    Auth::login($existingUser);
                    \Log::info('User logged in: ' . $existingUser->id);
                    
                    // Check role for existing user
                    if ($existingUser->role === 'admin') {
                        return redirect()->intended('/home');
                    }
                    return redirect()->intended('/dashboard');
                }
else {
            \Log::info('Creating new user with email: ' . $googleUser->getEmail());
            
            // Try to create user with explicit values matching your migration
            $userData = [
                'name' => $googleUser->getName() ?? 'Google User',
                'email' => $googleUser->getEmail(),
                'provider_name' => 'google',
                'provider_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => Hash::make(Str::random(16)),
                'phone' => 'NA', // Explicitly set to match migration default
                'role' => 'user', // Explicitly set to match migration default
                'balance' => 0, // Explicitly set to match migration default
            ];
            
            
            $user = User::create($userData);
            
            
                if ($user && $user->id) {
                Auth::login($user);
                \Log::info('New user logged in: ' . $user->id);
                return redirect()->intended('/dashboard');
            } else {
                \Log::error('User creation failed - user object is invalid');
                throw new Exception('Failed to create user in database');
            }
        }
        
    } catch (Exception $e) {
        \Log::error('Google Callback Exception: ' . $e->getMessage());
        \Log::error('Google Callback Exception Trace: ' . $e->getTraceAsString());
        
        return redirect()->route('login')->with('error', 'Google login failed: ' . $e->getMessage());
    }
}
}