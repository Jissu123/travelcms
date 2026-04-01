<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'package_category')) {
                $table->string('package_category')->nullable()->after('destination_id');
            }

            if (!Schema::hasColumn('packages', 'badge_text')) {
                $table->string('badge_text')->nullable()->after('slug');
            }

            if (!Schema::hasColumn('packages', 'hero_gallery')) {
                $table->json('hero_gallery')->nullable()->after('image_path');
            }

            if (!Schema::hasColumn('packages', 'duration_days')) {
                $table->unsignedInteger('duration_days')->nullable()->after('duration_text');
            }

            if (!Schema::hasColumn('packages', 'duration_nights')) {
                $table->unsignedInteger('duration_nights')->nullable()->after('duration_days');
            }

            if (!Schema::hasColumn('packages', 'total_days')) {
                $table->unsignedInteger('total_days')->default(1)->after('duration_nights');
            }

            if (!Schema::hasColumn('packages', 'save_amount')) {
                $table->decimal('save_amount', 10, 2)->nullable()->after('offer_price');
            }

            if (!Schema::hasColumn('packages', 'rating')) {
                $table->decimal('rating', 3, 1)->nullable()->after('save_amount');
            }

            if (!Schema::hasColumn('packages', 'review_count')) {
                $table->unsignedInteger('review_count')->nullable()->after('rating');
            }

            if (!Schema::hasColumn('packages', 'description')) {
                $table->longText('description')->nullable()->after('short_description');
            }

            if (!Schema::hasColumn('packages', 'city_day_breakup')) {
                $table->json('city_day_breakup')->nullable()->after('description');
            }

            if (!Schema::hasColumn('packages', 'feature_icons')) {
                $table->json('feature_icons')->nullable()->after('city_day_breakup');
            }

            if (!Schema::hasColumn('packages', 'highlights')) {
                $table->json('highlights')->nullable()->after('feature_icons');
            }

            if (!Schema::hasColumn('packages', 'daily_plans')) {
                $table->json('daily_plans')->nullable()->after('exclusions');
            }

            if (!Schema::hasColumn('packages', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('daily_plans');
            }

            if (!Schema::hasColumn('packages', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }

            if (!Schema::hasColumn('packages', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable()->after('meta_description');
            }

            if (!Schema::hasColumn('packages', 'og_image')) {
                $table->string('og_image')->nullable()->after('meta_keywords');
            }

            if (!Schema::hasColumn('packages', 'canonical_url')) {
                $table->string('canonical_url')->nullable()->after('og_image');
            }

            if (!Schema::hasColumn('packages', 'featured')) {
                $table->boolean('featured')->default(false)->after('sort_order');
            }
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $columns = [
                'package_category',
                'badge_text',
                'hero_gallery',
                'duration_days',
                'duration_nights',
                'total_days',
                'save_amount',
                'rating',
                'review_count',
                'description',
                'city_day_breakup',
                'feature_icons',
                'highlights',
                'daily_plans',
                'meta_title',
                'meta_description',
                'meta_keywords',
                'og_image',
                'canonical_url',
                'featured',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('packages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};