<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_gallery_images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('package_id')
                ->constrained('packages')
                ->cascadeOnDelete();

            $table->string('category', 50)->default('destination');
            // destination | stay | activity | sightseeing | other

            $table->string('city_name')->nullable();
            $table->string('title')->nullable();
            $table->string('image_path');
            $table->text('caption')->nullable();

            $table->boolean('is_cover')->default(false);
            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['package_id', 'category']);
            $table->index(['package_id', 'city_name']);
            $table->index(['package_id', 'is_active']);
            $table->index(['package_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_gallery_images');
    }
};