<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_day_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('package_day_id')
                ->constrained('package_days')
                ->cascadeOnDelete();

            $table->string('section_type', 60);
            /*
                notice_box
                transfer_box
                stay_card
                flight_card
                activity_slider
                meals_box
                recommendation_cards
                checkout_notice
                divider_line
                simple_text
                highlight_chips
            */

            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('icon')->nullable();

            $table->string('layout_style', 50)->nullable();
            // default | bordered | dotted | card | timeline | compact

            $table->json('content_json')->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['package_day_id', 'section_type']);
            $table->index(['package_day_id', 'is_active']);
            $table->index(['package_day_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_day_sections');
    }
};