<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\SeoSetting;
use App\Models\PageSeo;

class PageController extends Controller
{
    private function base($key)
    {
        $settings = SiteSetting::first();
        $seoGlobal = SeoSetting::first();
        $seoPage = PageSeo::where('page_key',$key)->where('is_active',1)->first();
        return compact('settings','seoGlobal','seoPage');
    }

    public function flight(){ return view('site.pages.flight', $this->base('flight')); }
    public function hotel(){ return view('site.pages.hotel', $this->base('hotel')); }
    public function bus(){ return view('site.pages.bus', $this->base('bus')); }
    public function offers(){ return view('site.pages.offers', $this->base('offers')); }
}
