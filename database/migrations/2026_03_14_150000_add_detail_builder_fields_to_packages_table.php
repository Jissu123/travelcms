<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('detail_duration_text')->nullable()->after('slug');
            $table->string('detail_stay_summary')->nullable()->after('detail_duration_text');
            $table->decimal('detail_offer_price', 12, 2)->nullable()->after('detail_stay_summary');
            $table->decimal('detail_strike_price', 12, 2)->nullable()->after('detail_offer_price');
            $table->string('detail_discount_text')->nullable()->after('detail_strike_price');
            $table->string('detail_cta_text')->nullable()->after('detail_discount_text');
            $table->string('detail_cta_phone')->nullable()->after('detail_cta_text');
            $table->string('detail_hero_video_url')->nullable()->after('detail_cta_phone');
            $table->boolean('detail_is_customizable')->default(false)->after('detail_hero_video_url');

            $table->json('detail_hero_gallery')->nullable()->after('detail_is_customizable');
            $table->json('detail_highlights')->nullable()->after('detail_hero_gallery');
            $table->json('detail_itinerary')->nullable()->after('detail_highlights');
            $table->json('detail_policies')->nullable()->after('detail_itinerary');
            $table->json('detail_summary')->nullable()->after('detail_policies');
            $table->json('detail_gallery')->nullable()->after('detail_summary');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'detail_duration_text',
                'detail_stay_summary',
                'detail_offer_price',
                'detail_strike_price',
                'detail_discount_text',
                'detail_cta_text',
                'detail_cta_phone',
                'detail_hero_video_url',
                'detail_is_customizable',
                'detail_hero_gallery',
                'detail_highlights',
                'detail_itinerary',
                'detail_policies',
                'detail_summary',
                'detail_gallery',
            ]);
        });
    }
};