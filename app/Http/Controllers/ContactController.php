<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\SeoSetting;
use App\Models\PageSeo;
use App\Models\Enquiry;

class ContactController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        $seoGlobal = SeoSetting::first();
        $seoPage = PageSeo::where('page_key','contact')->where('is_active',1)->first();
        return view('site.contact', compact('settings','seoGlobal','seoPage'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'email' => ['nullable','email','max:180'],
            'phone' => ['required','string','max:40'],
            'message' => ['nullable','string','max:2000'],
        ]);

        $data['source'] = 'contact';
        Enquiry::create($data);

        return back()->with('success','Thanks! We received your enquiry. Our team will contact you shortly.');
    }
}
