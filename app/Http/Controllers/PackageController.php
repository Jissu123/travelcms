<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\SeoSetting;
use App\Models\PageSeo;
use App\Models\Package;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $settings   = SiteSetting::first();
        $seoGlobal  = SeoSetting::first();
        $seoPage    = PageSeo::where('page_key','packages')
                            ->where('is_active',1)
                            ->first();

        $q = trim($request->get('q',''));
        $destination = trim($request->get('destination',''));

        // ✅ ALWAYS DEFINE QUERY FIRST
        $query = Package::where('is_active',1)->with('destination');

        // 🔍 SEARCH
        if (!empty($q)) {
            $query->where(function($x) use ($q){
                $x->where('title','like',"%{$q}%")
                  ->orWhere('slug','like',"%{$q}%");
            });
        }

        // 📍 DESTINATION FILTER
        if (!empty($destination)) {
            $query->whereHas('destination', function($d) use ($destination){
                $d->where('name','like',"%{$destination}%");
            });
        }

        // ✅ FINAL PAGINATION
        $packages = $query->orderByDesc('popular')
            ->orderByDesc('featured')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        // 🛑 SAFETY (IMPORTANT)
        if (!$packages) {
            $packages = collect();
        }

        return view('site.packages.index', [
            'settings'    => $settings,
            'seoGlobal'   => $seoGlobal,
            'seoPage'     => $seoPage,
            'packages'    => $packages,
            'q'           => $q,
            'destination' => $destination,
        ]);
    }

    public function show(string $slug)
    {
        $settings  = SiteSetting::first();
        $seoGlobal = SeoSetting::first();

        $package = Package::where('slug',$slug)
            ->where('is_active',1)
            ->with('destination')
            ->firstOrFail();

        $seoPage = PageSeo::where('page_key','package:'.$slug)
            ->where('is_active',1)
            ->first();

        return view('site.packages.show', compact('settings','seoGlobal','seoPage','package'));
    }
}