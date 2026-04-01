<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{

    /* ================= LOGIN ================= */

    public function showLogin()
    {
        return view('portal.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found'])->withInput();
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Please verify your email first'])->withInput();
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Invalid password'])->withInput();
        }

        Auth::login($user, $request->remember);
        $request->session()->regenerate();

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('portal.dashboard');
    }


    /* ================= LOGOUT ================= */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login')->with('success', 'Logged out successfully');
    }


    /* ================= SIGNUP ================= */

    public function showSignup()
    {
        return view('portal.signup');
    }

    public function signupPost(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $token = Str::random(64);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'token' => $token,
            'is_active' => 0
        ]);

        $activationLink = url('/portal/activate/' . $token);

        Mail::send('emails.verify', ['link' => $activationLink], function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Verify Your Account - Holiday Package Deal');
        });

        return back()->with('msg', 'Check your email to activate account');
    }


    /* ================= EMAIL VERIFY ================= */

    public function activate($token)
    {
        $user = User::where('token', $token)->first();

        if (!$user) {
            return redirect()->route('portal.login')->with('error', 'Invalid token');
        }

        $user->is_active = 1;
        $user->token = null;
        $user->save();

        Auth::login($user);

        return redirect()->route('portal.dashboard')
            ->with('success', 'Account verified successfully 🎉');
    }


    /* ================= FORGOT PASSWORD ================= */

    public function forgot()
    {
        return view('portal.forgot');
    }

    public function forgotPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email not found']);
        }

        $token = Str::random(64);

        $user->token = $token;
        $user->save();

        $resetLink = url('/portal/reset/' . $token);

        Mail::send('emails.reset', ['link' => $resetLink], function ($m) use ($user) {
            $m->to($user->email)->subject('Reset your password');
        });

        return back()->with('success', 'Password reset link sent to your email');
    }


    /* ================= RESET PASSWORD ================= */

    public function reset($token)
    {
        $user = User::where('token', $token)->first();

        if (!$user) {
            return redirect()->route('portal.login')->with('error', 'Invalid or expired link');
        }

        return view('portal.reset', compact('token'));
    }

    public function resetPost(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::where('token', $request->token)->first();

        if (!$user) {
            return redirect()->route('portal.login')->with('error', 'Invalid token');
        }

        $user->password = Hash::make($request->password);
        $user->token = null;
        $user->save();

        return redirect()->route('portal.login')
            ->with('msg', 'Password updated successfully 🎉');
    }

}