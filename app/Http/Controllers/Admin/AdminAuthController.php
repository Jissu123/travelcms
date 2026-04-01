<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    /**
     * Show Login Page
     */
    public function showLogin()
    {
        // already login hai toh redirect
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Handle Login
     */
    public function login(Request $request)
    {
        $creds = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($creds, $remember)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // 🔥 Role Check (IMPORTANT)
            if (!in_array($user->role ?? 'customer', ['admin', 'editor'])) {
                Auth::logout();

                return back()
                    ->withErrors(['email' => 'Admin access not allowed.'])
                    ->withInput();
            }

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Invalid credentials'])
            ->withInput();
    }

    /**
     * Handle Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}