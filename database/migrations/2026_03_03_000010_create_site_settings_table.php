<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            return; // already exists
        }

Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name',120)->nullable();
            $table->string('logo_path',240)->nullable();
            $table->string('favicon_path',240)->nullable();

            $table->string('primary_color',20)->nullable();
            $table->string('accent_color',20)->nullable();
            $table->string('currency',10)->default('INR');
            $table->string('language',10)->default('en');

            $table->string('contact_phone',40)->nullable();
            $table->string('contact_email',180)->nullable();
            $table->string('contact_address',240)->nullable();

            $table->string('social_facebook',240)->nullable();
            $table->string('social_instagram',240)->nullable();
            $table->string('social_youtube',240)->nullable();
            $table->string('social_twitter',240)->nullable();

            $table->string('footer_about',600)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};

