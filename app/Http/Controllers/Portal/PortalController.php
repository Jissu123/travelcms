<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Traveller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;


class PortalController extends Controller
{
    /* ================= PROFILE ================= */

    public function profile()
    {
        $user = auth()->user();
        return view('portal.profile', compact('user'));
    }


    /* ================= UPDATE PROFILE ================= */

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'dob' => 'nullable|date',
            'gender' => 'nullable',
            'address' => 'nullable'
        ]);

        $user = auth()->user();

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Profile updated successfully');
    }


    /* ================= UPDATE PASSWORD ================= */

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password'
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password incorrect');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully');
    }


    /* ================= TRAVELLERS LIST ================= */

    public function travellers()
    {
        $travellers = Traveller::where('user_id', auth()->id())->get();

        return view('portal.travellers', compact('travellers'));
    }


    /* ================= ADD TRAVELLER ================= */

    public function storeTraveller(Request $request)
    {
        // DEBUG (optional)
        // dd($request->all());

        Traveller::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender, // ✅ FIX
            'dob' => $request->dob,       // ✅ FIX
            'passport_no' => $request->passport_no,
            'passport_expiry' => $request->passport_expiry,
        ]);

        return back()->with('success', 'Traveller Added Successfully');
    }
    
    public function updateTraveller(Request $request, $id)
    {
        $traveller = Traveller::findOrFail($id);

        $traveller->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'passport_no' => $request->passport_no,
            'passport_expiry' => $request->passport_expiry,
        ]);

        return back()->with('success', 'Traveller updated successfully');
    }

    public function deleteTraveller($id)
    {
        Traveller::findOrFail($id)->delete();

        return back()->with('success', 'Traveller deleted successfully');
    }
 

    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/portal/login');
    }


    public function signupPost(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        $token = Str::random(60);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'activation_token' => $token,
            'is_active' => 0
        ]);

        // SEND EMAIL
        Mail::send('emails.activate', ['token' => $token], function ($msg) use ($user) {
            $msg->to($user->email);
            $msg->subject('Activate your account');
        });

        return view('portal.check-email');
    }
}