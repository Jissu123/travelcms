<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Currency;

class PreferenceController extends Controller
{
    public function setLocale(string $locale)
    {
        $allowed = ['en','hi'];
        if (!in_array($locale, $allowed, true)) $locale = 'en';
        session(['locale' => $locale]);
        return back();
    }

    public function setCurrency(string $code)
    {
        $code = strtoupper($code);
        $ok = Currency::where('code',$code)->where('is_active',1)->exists();
        session(['currency' => $ok ? $code : 'INR']);
        return back();
    }
}