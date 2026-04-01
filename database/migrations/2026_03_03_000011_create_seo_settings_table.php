<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('seo_settings')) {
            return; // already exists
        }

Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();
            $table->string('meta_title',180)->nullable();
            $table->string('meta_description',320)->nullable();
            $table->string('meta_keywords',400)->nullable();

            $table->string('og_title',180)->nullable();
            $table->string('og_description',320)->nullable();
            $table->string('og_image_path',240)->nullable();

            $table->string('twitter_handle',80)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_settings');
    }
};

