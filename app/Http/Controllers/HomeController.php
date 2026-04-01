<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Models\SiteSetting;
use App\Models\SeoSetting;
use App\Models\PageSeo;
use App\Models\HomeSection;
use App\Models\HomeSlider;
use App\Models\WhyChooseItem;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\Offer; // 🔥 ADD THIS

class HomeController extends Controller
{

    /* =========================================
       HOME PAGE
    ========================================= */
    public function index()
    {
        $settings = SiteSetting::first();
        $seoGlobal = SeoSetting::first();
        $seoPage = PageSeo::where('page_key', 'home')->where('is_active', 1)->first();

        $sections = HomeSection::all()->keyBy('key');

        /* ---------- HERO SLIDERS ---------- */
        $homeSliders = HomeSlider::where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($s) {
                return (object)[
                    'id'         => $s->id,
                    'title'      => trim((string)($s->title ?? '')),
                    'subtitle'   => trim((string)($s->subtitle ?? '')),
                    'image_url'  => $s->image_path ? Storage::url($s->image_path) : null,
                    'sort_order' => $s->sort_order ?? 0,
                ];
            })
            ->filter(fn($s) => !empty($s->image_url))
            ->values();

        /* ---------- 🔥 FOOTER DESTINATIONS ---------- */
        $domesticDestinations = Destination::where('is_active', 1)
            ->where('category', 'domestic')
            ->orderByDesc('id')
            ->take(40)
            ->get();

        $internationalDestinations = Destination::where('is_active', 1)
            ->where('category', 'international')
            ->orderByDesc('id')
            ->take(40)
            ->get();

        /* ---------- 🔥 OFFER POPUP ---------- */
        $today = now()->toDateString();

        $offer = Offer::where('is_active', 1)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->latest()
            ->first();

        return view('site.home', compact(
            'settings',
            'seoGlobal',
            'seoPage',
            'sections',
            'homeSliders',
            'domesticDestinations',       // ✅ ADDED
            'internationalDestinations' ,  // ✅ ADDED
            'offer'
        ));
    }

    /* =========================================
       HOME API (AJAX DATA)
    ========================================= */
    public function apiHome()
    {
        $settings = SiteSetting::first();
        $sections = HomeSection::all()->keyBy('key');

        /* ---------- SLIDERS ---------- */
        $sliders = HomeSlider::where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($s) => [
                'id'         => $s->id,
                'title'      => trim((string)($s->title ?? '')),
                'subtitle'   => trim((string)($s->subtitle ?? '')),
                'image_url'  => $s->image_path ? Storage::url($s->image_path) : null,
                'sort_order' => $s->sort_order ?? 0,
            ])
            ->filter(fn($s) => !empty($s['image_url']))
            ->values();

        /* ---------- WHY CHOOSE ---------- */
        $why = WhyChooseItem::where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($i) => [
                'title' => $i->title,
                'icon'  => $i->icon,
            ]);

        /* ---------- DESTINATIONS ---------- */
        $domestic = Destination::where('is_active', 1)
            ->where('category', 'domestic')
            ->orderByDesc('id')
            ->limit(12)
            ->get()
            ->map(fn($d) => [
                'name'           => $d->name,
                'slug'           => $d->slug,
                'starting_price' => $d->starting_price,
                'image_url'      => $d->image_path ? Storage::url($d->image_path) : null,
            ]);

        $international = Destination::where('is_active', 1)
            ->where('category', 'international')
            ->orderByDesc('id')
            ->limit(12)
            ->get()
            ->map(fn($d) => [
                'name'           => $d->name,
                'slug'           => $d->slug,
                'starting_price' => $d->starting_price,
                'image_url'      => $d->image_path ? Storage::url($d->image_path) : null,
            ]);

        /* ---------- POPULAR PACKAGES ---------- */
        $popularPackages = Package::where('is_active', 1)
            ->where('popular', 1)
            ->orderByDesc('id')
            ->limit(12)
            ->with('destination')
            ->get()
            ->map(fn($p) => [
                'title'       => $p->title,
                'slug'        => $p->slug,
                'duration'    => ($p->duration_nights ?? 0) . 'N/' . ($p->duration_days ?? 0) . 'D',
                'price'       => $p->price,
                'image_url'   => $p->image_path ? Storage::url($p->image_path) : null,
                'destination' => $p->destination?->name,
            ]);

        /* ---------- TESTIMONIALS ---------- */
        $testimonials = Testimonial::where('is_active', 1)
            ->orderBy('sort_order')
            ->limit(12)
            ->get()
            ->map(fn($t) => [
                'name'      => $t->name,
                'rating'    => $t->rating,
                'review'    => $t->review,
                'photo_url' => $t->photo_path ? Storage::url($t->photo_path) : null,
            ]);

        return response()->json([
            'sections' => $sections->map(fn($s) => [
                'is_active' => (int)($s->is_active ?? 1),
                'kicker'    => $s->kicker,
                'title'     => $s->title,
                'subtitle'  => $s->subtitle,
            ]),
            'sliders'         => $sliders,
            'why'             => $why,
            'destinations'    => [
                'domestic' => $domestic,
                'international' => $international
            ],
            'popularPackages' => $popularPackages,
            'testimonials'    => $testimonials,
            'meta' => [
                'brand' => $settings->brand_name ?? 'TravelCMS',
                'phone' => $settings->contact_phone ?? '',
            ],
        ]);
    }

    /* =========================================
       SITEMAP
    ========================================= */
    public function sitemap()
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0'],
            ['loc' => url('/packages'), 'priority' => '0.9'],
        ];

        Destination::where('is_active', 1)->get()->each(function ($d) use (&$urls) {
            $urls[] = ['loc' => route('destinations.show', $d->slug), 'priority' => '0.7'];
        });

        Package::where('is_active', 1)->get()->each(function ($p) use (&$urls) {
            $urls[] = ['loc' => route('packages.show', $p->slug), 'priority' => '0.8'];
        });

        $xml = view('site.seo.sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    /* =========================================
       ROBOTS.TXT
    ========================================= */
    public function robots()
    {
        $robots = DB::table('robots_settings')->where('id', 1)->first();

        $content = $robots?->content ?? "User-agent: *\nDisallow:\nSitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200)->header('Content-Type', 'text/plain');
    }



}