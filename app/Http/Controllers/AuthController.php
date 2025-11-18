<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'verification_token' => Str::random(60),
        ]);
        $verificationLink = route('verification.verify', ['token' => $user->verification_token, 'email' => $user->email]);

        return redirect()->route('login')->with('success', 'Registration successful! Please check your email to verify your account.');
    }

    public function verifyEmail(Request $request)
    {
        $user = User::where('email', $request->email)
            ->where('verification_token', $request->token)
            ->first();

        if (!empty($user)) {
            return redirect()->route('login')->with('error', 'Invalid verification link or token.');
        }
        $user->verification_token = null;
        $user->save();
        return redirect()->route('login')->with('success', 'Email successfully verified! You can now log in.');
    }

    // --- Login ---
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('bookings.list'));
    }

    // --- Logout ---
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
