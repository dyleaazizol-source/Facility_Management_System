<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guest;
use App\Models\Admin;
use App\Models\Management;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {

        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        $inputUsername = trim($credentials['username']);
        $plainPassword = $credentials['password'];

        $adminUser = Admin::where('Username', $inputUsername)->first();

        if ($adminUser && $adminUser->Password === $plainPassword) {
            Auth::guard('admin')->login($adminUser);
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
        }

        $managementUser = Management::where('Username', $inputUsername)->first();

        if ($managementUser && $managementUser->Password === $plainPassword) {
            Auth::guard('management')->login($managementUser);
            $request->session()->regenerate();
            return redirect()->route('management.dashboard')->with('success', 'Welcome back, Management Team!');
        }

        $guestUser = Guest::where('Username', $inputUsername)->first();

        if ($guestUser && $guestUser->Password === $plainPassword) {
            Auth::guard('guest')->login($guestUser);
            $request->session()->regenerate();
            return redirect()->route('guest.dashboard')->with('success', 'Welcome back! Enjoy your stay.');
        }

        return back()->withErrors([
            'username' => 'Invalid credentials. Please check your username and password.',
        ])->onlyInput('username');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function checkForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $guest = Guest::where('Email', $request->email)->first();

        if (!$guest) {
            return back()->withErrors([
                'email' => 'No account found with this email address.'
            ])->withInput();
        }

        session(['reset_email' => $guest->Email]);

        return redirect()->route('reset-password');
    }

    public function showResetPasswordForm()
    {
        if (!session()->has('reset_email')) {
            return redirect()->route('forgot.password')->withErrors([
                'email' => 'Please verify your email first.'
            ]);
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        if (!session()->has('reset_email')) {
            return redirect()->route('forgot.password')->withErrors([
                'email' => 'Session expired. Please try again.'
            ]);
        }

        $guest = Guest::where('Email', session('reset_email'))->first();

        if (!$guest) {
            return redirect()->route('forgot-password')->withErrors([
                'email' => 'User not found.'
            ]);
        }

        $guest->Password = $request->password;
        $guest->save();

        session()->forget('reset_email');

        return redirect('/login')->with('success', 'Password has been reset successfully. Please login with your new password.');
    }

    public function logout(Request $request)
    {
        Auth::guard('guest')->logout();
        Auth::guard('admin')->logout();
        Auth::guard('management')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
