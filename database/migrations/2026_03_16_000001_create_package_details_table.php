<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete()->unique();

            $table->boolean('is_active')->default(true);

            $table->string('page_title')->nullable();
            $table->string('duration_badge')->nullable();

            $table->json('city_days')->nullable();        // [{days:3, city:"Reykjavik"}]
            $table->json('feature_icons')->nullable();    // [{icon:"bi bi-car-front", label:"Transfer Included"}]
            $table->json('hero_gallery')->nullable();     // ["path1","path2"]

            $table->decimal('sidebar_price', 12, 2)->nullable();
            $table->decimal('sidebar_old_price', 12, 2)->nullable();
            $table->decimal('sidebar_rating', 4, 1)->nullable();
            $table->integer('sidebar_reviews')->nullable();
            $table->string('sidebar_button_text')->nullable();
            $table->string('sidebar_phone')->nullable();

            $table->json('route_cards')->nullable();      // ["Reykjavík -> Akureyri", ...]
            $table->json('stay_categories')->nullable();  // ["Deluxe", "Premium"]
            $table->json('trip_highlights')->nullable();  // ["point 1", "point 2"]

            $table->longText('tab_itinerary_html')->nullable();
            $table->longText('tab_summary_html')->nullable();
            $table->longText('tab_activities_html')->nullable();
            $table->longText('tab_flights_html')->nullable();
            $table->longText('tab_stay_html')->nullable();
            $table->longText('tab_transfers_html')->nullable();

            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('know_before_you_go')->nullable();

            $table->json('more_links')->nullable();       // [{label:"Iceland Tour Packages", url:"#"}]

            $table->longText('confirmation_policy')->nullable();
            $table->longText('refund_policy')->nullable();
            $table->longText('cancellation_policy')->nullable();

            $table->string('promo_title')->nullable();
            $table->string('promo_subtitle')->nullable();
            $table->string('promo_button_text')->nullable();
            $table->string('promo_button_link')->nullable();
            $table->string('promo_image_left')->nullable();
            $table->string('promo_image_right')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_details');
    }
};