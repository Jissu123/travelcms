<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\Package;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $goa = Destination::updateOrCreate(
            ['slug' => 'goa'],
            ['name' => 'Goa', 'short_desc' => 'Beaches, nightlife, and scenic vibes.', 'is_active' => true, 'sort_order' => 1]
        );

        $kashmir = Destination::updateOrCreate(
            ['slug' => 'kashmir'],
            ['name' => 'Kashmir', 'short_desc' => 'Valleys, snow, shikara & unforgettable views.', 'is_active' => true, 'sort_order' => 2]
        );

        Package::updateOrCreate(
            ['slug' => 'goa-3n4d'],
            [
                'destination_id' => $goa->id,
                'title' => 'Goa 3N / 4D Budget Holiday',
                'duration_nights' => 3,
                'duration_days' => 4,
                'price_from' => 7999,
                'inclusions' => "• 3★ Hotel\n• Breakfast\n• Airport / Station pickup-drop\n• North + South sightseeing",
                'exclusions' => "• Personal expenses\n• Water sports",
                'itinerary' => "Day 1: Arrival + leisure\nDay 2: North Goa\nDay 3: South Goa + Dinner cruise (optional)\nDay 4: Departure",
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        Package::updateOrCreate(
            ['slug' => 'kashmir-5n6d'],
            [
                'destination_id' => $kashmir->id,
                'title' => 'Kashmir 5N / 6D Classic',
                'duration_nights' => 5,
                'duration_days' => 6,
                'price_from' => 14999,
                'inclusions' => "• Hotel + Houseboat\n• Breakfast & Dinner\n• Gulmarg + Pahalgam + Sonmarg",
                'exclusions' => "• Gondola tickets\n• Pony rides\n• Personal expenses",
                'itinerary' => "Day 1: Srinagar\nDay 2: Gulmarg\nDay 3: Pahalgam\nDay 4: Sonmarg\nDay 5: Srinagar local\nDay 6: Departure",
                'is_active' => true,
                'sort_order' => 2,
            ]
        );
    }
}
