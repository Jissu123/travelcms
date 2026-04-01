<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('page_seos')) {
            return; // already exists
        }

Schema::create('page_seos', function (Blueprint $table) {
            $table->id();
            $table->string('page_key',140);
            $table->string('page_url',240)->nullable();

            $table->string('meta_title',180)->nullable();
            $table->string('meta_description',320)->nullable();
            $table->string('meta_keywords',400)->nullable();

            $table->string('og_title',180)->nullable();
            $table->string('og_description',320)->nullable();
            $table->string('og_image_path',240)->nullable();

            $table->string('canonical_url',240)->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->index(['page_key','is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_seos');
    }
};

