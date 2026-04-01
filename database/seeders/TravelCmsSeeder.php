<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\SiteSetting;
use App\Models\SeoSetting;
use App\Models\HomeSection;
use App\Models\HomeSlider;
use App\Models\WhyChooseItem;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Testimonial;

class TravelCmsSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        if (!User::where('email', 'admin@travelcms.test')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@travelcms.test',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
            ]);
        }

        // Site settings
        SiteSetting::firstOrCreate(['id' => 1], [
            'brand_name' => 'Holiday Package Deal',
            'primary_color' => '#0d6efd',
            'accent_color' => '#ffb100',
            'currency' => 'INR',
            'language' => 'en',
            'contact_phone' => '+91 9599-222-077',
            'contact_email' => 'info@example.com',
            'contact_address' => 'Your Office Address, City, India',
            'footer_about' => 'We craft beautiful trips with transparent pricing, reliable partners, and 24×7 support.'
        ]);

        // Global SEO
        SeoSetting::firstOrCreate(['id' => 1], [
            'meta_title' => 'Holiday Package Deal | Flights • Hotels • Buses • Packages',
            'meta_description' => 'Book flights, hotels, buses and curated holiday packages with 24×7 trip support.',
            'meta_keywords' => 'holiday packages, flights, hotels, buses, travel deals',
            'og_title' => 'Holiday Package Deal',
            'og_description' => 'Travel made easy with 24×7 support.'
        ]);
        
        // ---- NAV ITEMS (Header menu) ----
        \App\Models\NavItem::updateOrCreate(
        ['label' => 'Home'],
        ['route_name'=>'home','url'=>null,'icon_class'=>'bi-house','badge_text'=>null,'badge_variant'=>'success','sort_order'=>1,'is_active'=>1]
        );

        \App\Models\NavItem::updateOrCreate(
        ['label' => 'Flight'],
        ['route_name'=>'flight','url'=>null,'icon_class'=>'bi-airplane','badge_text'=>null,'badge_variant'=>'success','sort_order'=>2,'is_active'=>1]
        );

        \App\Models\NavItem::updateOrCreate(
        ['label' => 'Hotel'],
        ['route_name'=>'hotel','url'=>null,'icon_class'=>'bi-building','badge_text'=>'NEW','badge_variant'=>'success','sort_order'=>3,'is_active'=>1]
        );

        \App\Models\NavItem::updateOrCreate(
        ['label' => 'Bus'],
        ['route_name'=>'bus','url'=>null,'icon_class'=>'bi-bus-front','badge_text'=>null,'badge_variant'=>'success','sort_order'=>4,'is_active'=>1]
        );

        \App\Models\NavItem::updateOrCreate(
        ['label' => 'Packages'],
        ['route_name'=>'packages.index','url'=>null,'icon_class'=>'bi-briefcase','badge_text'=>null,'badge_variant'=>'success','sort_order'=>5,'is_active'=>1]
        );

        \App\Models\NavItem::updateOrCreate(
        ['label' => 'Offers'],
        ['route_name'=>'offers','url'=>null,'icon_class'=>'bi-tag','badge_text'=>null,'badge_variant'=>'success','sort_order'=>6,'is_active'=>1]
        );

        \App\Models\NavItem::updateOrCreate(
        ['label' => 'Contact'],
        ['route_name'=>'contact','url'=>null,'icon_class'=>'bi-telephone','badge_text'=>null,'badge_variant'=>'success','sort_order'=>7,'is_active'=>1]
        );

        // ---- CURRENCIES (sample rates, update later) ----
        \App\Models\Currency::updateOrCreate(['code'=>'INR'], ['name'=>'Indian Rupee','symbol'=>'₹','rate_to_inr'=>1,'is_active'=>1]);
        \App\Models\Currency::updateOrCreate(['code'=>'USD'], ['name'=>'US Dollar','symbol'=>'$','rate_to_inr'=>83,'is_active'=>1]);
        \App\Models\Currency::updateOrCreate(['code'=>'AED'], ['name'=>'UAE Dirham','symbol'=>'د.إ','rate_to_inr'=>22.6,'is_active'=>1]);

        // Home Sections (dynamic headings)
        $sections = [
            ['key' => 'hero', 'kicker' => null, 'title' => null, 'subtitle' => 'Search is reusable for packages • Fast results'],
            ['key' => 'why', 'kicker' => 'Why Choose Us', 'title' => 'Travel that feels effortless', 'subtitle' => 'Transparent pricing • Reliable stays • 24×7 support'],
            ['key' => 'destinations', 'kicker' => 'Top Selling Destinations', 'title' => 'Choose your vibe', 'subtitle' => 'Domestic + International best sellers'],
            ['key' => 'popular_packages', 'kicker' => 'Most Popular Packages', 'title' => 'Hot picks right now', 'subtitle' => 'Best value packages • limited seats'],
            ['key' => 'travel_care', 'kicker' => 'Your Travel, Our Care', 'title' => 'Your Travel, Our Care', 'subtitle' => '24×7 Trip Support'],
            ['key' => 'testimonials', 'kicker' => 'Testimonials', 'title' => 'Loved by travelers', 'subtitle' => 'Real reviews from our happy clients'],
        ];

        foreach ($sections as $s) {
            HomeSection::firstOrCreate(['key' => $s['key']], [
                'kicker' => $s['kicker'],
                'title' => $s['title'],
                'subtitle' => $s['subtitle'],
                'is_active' => 1
            ]);
        }

        // Sliders
        HomeSlider::firstOrCreate(['title' => 'Let us take you where your heart longs to be…'], [
            'subtitle' => 'Flights • Hotels • Buses • Packages',
            'image_path' => null,
            'sort_order' => 1,
            'is_active' => 1
        ]);

        HomeSlider::firstOrCreate(['title' => 'Plan. Book. Travel. Repeat.'], [
            'subtitle' => 'Exciting deals and all-inclusive rates',
            'image_path' => null,
            'sort_order' => 2,
            'is_active' => 1
        ]);

        // Why choose items
        $why = [
            ['title' => 'All Inclusive Rates', 'icon' => 'bi-currency-rupee'],
            ['title' => 'Exciting Deals', 'icon' => 'bi-lightning-charge'],
            ['title' => '24/7 Support', 'icon' => 'bi-headset'],
            ['title' => 'Authentic Food', 'icon' => 'bi-egg-fried'],
            ['title' => 'Clean Hotel Rooms', 'icon' => 'bi-house-check'],
        ];
        $i = 1;
        foreach ($why as $w) {
            WhyChooseItem::firstOrCreate(['title' => $w['title']], [
                'icon' => $w['icon'],
                'sort_order' => $i++,
                'is_active' => 1
            ]);
        }

        // Destinations
        $destinations = [
            ['name' => 'Goa', 'category' => 'domestic', 'starting_price' => 8999],
            ['name' => 'Kashmir', 'category' => 'domestic', 'starting_price' => 12999],
            ['name' => 'Manali', 'category' => 'domestic', 'starting_price' => 7999],
            ['name' => 'Kerala', 'category' => 'domestic', 'starting_price' => 11999],
            ['name' => 'Thailand', 'category' => 'international', 'starting_price' => 24999],
            ['name' => 'Dubai', 'category' => 'international', 'starting_price' => 34999],
            ['name' => 'Vietnam', 'category' => 'international', 'starting_price' => 29999],
            ['name' => 'Bali', 'category' => 'international', 'starting_price' => 36999],
        ];

        foreach ($destinations as $d) {
            Destination::updateOrCreate(
                ['slug' => Str::slug($d['name'])],
                [
                    'name' => $d['name'],
                    'category' => $d['category'],
                    'starting_price' => $d['starting_price'],
                    'short_desc' => 'Best time to visit, top attractions, and curated stays.',
                    'long_desc' => null,
                    'is_active' => 1
                ]
            );
        }

        // Packages (only if destination_id exists)
        $goa = Destination::where('slug', 'goa')->first();
        if ($goa) {
            Package::updateOrCreate(
                ['slug' => 'goa-3n4d-classic'],
                [
                    'destination_id' => $goa->id,
                    'title' => 'Goa 3N/4D Classic Escape',
                    'duration_nights' => 3,
                    'duration_days' => 4,
                    'price' => 10999,
                    'currency' => 'INR',
                    'popular' => 1,
                    'featured' => 1,
                    'inclusions' => "• 3★ Hotel\n• Breakfast\n• Transfers\n• North & South Goa",
                    'exclusions' => "• Personal expenses\n• Entry tickets\n• GST",
                    'itinerary' => "Day 1: Arrival + Leisure\nDay 2: North Goa\nDay 3: South Goa\nDay 4: Departure",
                    'is_active' => 1
                ]
            );
        }

        $thai = Destination::where('slug', 'thailand')->first();
        if ($thai) {
            Package::updateOrCreate(
                ['slug' => 'thailand-5n6d-bangkok-pattaya'],
                [
                    'destination_id' => $thai->id,
                    'title' => 'Thailand 5N/6D Bangkok + Pattaya',
                    'duration_nights' => 5,
                    'duration_days' => 6,
                    'price' => 37999,
                    'currency' => 'INR',
                    'popular' => 1,
                    'featured' => 0,
                    'inclusions' => "• Hotel\n• Breakfast\n• Transfers\n• Coral Island",
                    'exclusions' => "• Flights\n• Visa\n• Personal expenses\n• GST",
                    'itinerary' => "Day 1: Arrival\nDay 2: Pattaya\nDay 3: Coral Island\nDay 4: Bangkok\nDay 5: Leisure\nDay 6: Departure",
                    'is_active' => 1
                ]
            );
        }

        // Testimonials
        $ts = [
            ['name' => 'Rohit Sharma', 'rating' => 5, 'review' => 'Very smooth booking and great support throughout the trip.'],
            ['name' => 'Neha Verma', 'rating' => 5, 'review' => 'Hotels were clean, itinerary was perfect, and pricing was transparent.'],
            ['name' => 'Amit Singh', 'rating' => 4, 'review' => 'Great deals! Quick response and helpful team.'],
        ];
        $o = 1;
        foreach ($ts as $t) {
            Testimonial::updateOrCreate(
                ['name' => $t['name']],
                [
                    'rating' => $t['rating'],
                    'review' => $t['review'],
                    'sort_order' => $o++,
                    'is_active' => 1
                ]
            );
        }

        // Robots
        DB::table('robots_settings')->updateOrInsert(
            ['id' => 1],
            ['content' => "User-agent: *\nDisallow:\nSitemap: " . url('/sitemap.xml') . "\n"]
        );
    }
}