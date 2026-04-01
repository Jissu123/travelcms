<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\SeoSetting;
use App\Models\PageSeo;
use App\Models\Destination;

class DestinationController extends Controller
{
    public function show(string $slug)
    {
        $settings = SiteSetting::first();
        $seoGlobal = SeoSetting::first();

        $destination = Destination::where('slug',$slug)->where('is_active',1)
            ->with(['packages' => function($q){
                $q->where('is_active',1)->orderByDesc('popular')->orderByDesc('id')->limit(24);
            }])->firstOrFail();

        $seoPage = PageSeo::where('page_key','destination:'.$slug)->where('is_active',1)->first();

        return view('site.destinations.show', compact('settings','seoGlobal','seoPage','destination'));
    }
}
