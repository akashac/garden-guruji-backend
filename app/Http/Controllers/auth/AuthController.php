<?php

namespace App\Http\Controllers\auth;

use App\Helpers\PasswordHash;
use App\Http\Controllers\Controller;
use App\Models\BlockedIP;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{

    public function register(Request $request)
    {

        $rules = [
            'email'                 => 'required|email|unique:hd4px_users,email',
            'phone'                 => 'required|string|max:20|unique:hd4px_users,phone',
            'password'              => 'required|min:6|confirmed',
            'name'                  => 'required|string|max:120',
        ];

        $validated = $request->validate($rules);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'],
            'password'          => $validated['password'],
            'role_id'           => 1,
            'email_verified_at' => null,
        ]);

        // Dispatch email verification link
        event(new Registered($user));

        return response()->json([
            'message' => 'Registered successfully. Please verify your email.',
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'  => 'required',
            'password' => 'required'
        ]);


        $ip = $request->ip();
        $key = 'login_attempts_' . Str::lower($request->email) . '|' . $ip;
        /*
           // Check if IP is blocked for 24 hours
           if (BlockedIP::where('ip_address', $ip)->where('created_at', '>=', now()->subHours(24))->exists()) {
               return response()->json(['message' => 'Your IP is temporarily blocked due to multiple failed login attempts. Try again later.'], 403);
           }

           // Rate Limit - Block after 5 failed attempts for 1 hour
           if (RateLimiter::tooManyAttempts($key, 5)) {
               return response()->json(['message' => 'Too many login attempts. Try again later.'], 429);
           }

           */

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return $this->handleFailedLogin($ip);
        }


        // Check if password is hashed with Laravel bcrypt
        if ($this->isBcryptHash($user->password) && Hash::check($request->password, $user->password)) {
            return $this->generateAuthResponse($user, $key);
        }

        // Check WordPress password using our helper
        $wp_hasher = new PasswordHash(8, true);
        if ($wp_hasher->checkPassword($request->password, $user->password)) {
            // If valid, rehash with Laravel's bcrypt and update the database
            $user->password = Hash::make($request->password);
            $user->save();

            return $this->generateAuthResponse($user, $key);
        }

        return $this->handleFailedLogin($ip);
    }

    private function isBcryptHash($hash)
    {
        return strlen($hash) === 60 && preg_match('/^\$2[ayb]\$/', $hash);
    }

    private function handleFailedLogin($ip)
    {
        $key = "failed_logins_$ip";

        // Increase failed login count
        RateLimiter::hit($key, 3600); // Add attempt (expires in 1 hour)

        $attempts = RateLimiter::attempts($key); // Get failed attempt count

        // If the IP fails 5 times, block it permanently for 24 hours
        if ($attempts >= 5) {
            BlockedIP::firstOrCreate(['ip_address' => $ip], ['created_at' => now()]);
            return response()->json(['message' => 'Your IP is blocked due to multiple failed login attempts.'], 403);
        }

        throw ValidationException::withMessages([
            'message' => 'Invalid credentials'
        ]);
    }

    private function generateAuthResponse($user, $key)
    {
        RateLimiter::clear($key); // Reset failed attempts on success
        RateLimiter::clear("failed_logins_" . request()->ip()); // Remove IP tracking
        Cache::forget("failed_logins_" . Str::lower($user->user_id)); // Remove user tracking

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'email' => $user->email,
                'name' => $user->name,
                'role'  => $user->role->name
            ],
        ], 200);
    }

    // Logout method: revokes the current token
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully'], 200);
    }


    public function me(Request $request)
    {
        $user = $request->user()->load('role:id,name');

        // If your users table might not have 'name', fall back to email prefix
        $displayName = $user->name ?? explode('@', $user->email)[0];

        $token = $request->user()->currentAccessToken();
        return response()->json([
            'token' => $token,
            'user'  => [
                'email' => $user->email,
                'name' => $user->name,
                'role'  => $user->role->name
            ],
        ], 200);
    }
}
