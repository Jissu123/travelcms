<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;

use App\Models\SiteSetting;
use App\Models\SeoSetting;
use App\Models\Destination;
use App\Models\Offer;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('site.*', function ($view) {

            /* ===============================
               🔹 GLOBAL SETTINGS
            =============================== */
            $settings = SiteSetting::first();
            $seoGlobal = SeoSetting::first();

            /* ===============================
               🔥 FOOTER DESTINATIONS
            =============================== */
            $domesticDestinations = [];

            if (Schema::hasTable('destinations')) {
                $domesticDestinations = Destination::where('is_active', 1)
                    ->where('category', 'domestic')
                    ->orderByDesc('id')
                    ->take(40)
                    ->get();
            }

            $internationalDestinations = [];

            if (Schema::hasTable('destinations')) {
                $internationalDestinations = Destination::where('is_active', 1)
                    ->where('category', 'international')
                    ->orderByDesc('id')
                    ->take(40)
                    ->get();
            }

            /* ===============================
               🔥 OFFER POPUP GLOBAL
            =============================== */
            $offer = null;

            if (Schema::hasTable('offers')) {

                $today = now()->toDateString();

                $offer = Offer::where('is_active', 1)
                    ->whereDate('start_date', '<=', $today)
                    ->whereDate('end_date', '>=', $today)
                    ->latest()
                    ->first();
                $view->with([
                    'offer' => $offer
                ]);
            }

            /* ===============================
               🔹 PASS TO ALL VIEWS
            =============================== */
            $view->with([
                'settings' => $settings,
                'seoGlobal' => $seoGlobal,
                'domesticDestinations' => $domesticDestinations,
                'internationalDestinations' => $internationalDestinations,
                'offer' => $offer, // ✅ FIXED
            ]);
            
            $offer = Offer::where('is_active',1)->latest()->first();

            $view->with('offer',$offer);
        });
    }
}