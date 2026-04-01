<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ If table does not exist, create full table (new schema)
        if (!Schema::hasTable('destinations')) {
            Schema::create('destinations', function (Blueprint $table) {
                $table->id();
                $table->string('name', 140);
                $table->string('slug', 180)->unique();

                // NEW required fields
                $table->enum('category', ['domestic', 'international'])->default('domestic');
                $table->decimal('starting_price', 12, 2)->nullable();
                $table->string('image_path', 240)->nullable();

                // Old/compatible fields
                $table->string('short_desc', 300)->nullable();
                $table->text('long_desc')->nullable();

                // Common fields
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['category', 'is_active'], 'idx_category_active');
            });

            return;
        }

        // ✅ If table exists, "upgrade" schema safely (no error)
        Schema::table('destinations', function (Blueprint $table) {
            // OLD projects often have: short_desc(500), hero_image, sort_order
            // Our project needs: category, starting_price, image_path, long_desc

            if (!Schema::hasColumn('destinations', 'category')) {
                $table->enum('category', ['domestic', 'international'])->default('domestic')->after('slug');
            }

            if (!Schema::hasColumn('destinations', 'starting_price')) {
                $table->decimal('starting_price', 12, 2)->nullable()->after('category');
            }

            if (!Schema::hasColumn('destinations', 'image_path')) {
                $table->string('image_path', 240)->nullable()->after('starting_price');
            }

            if (!Schema::hasColumn('destinations', 'long_desc')) {
                $table->text('long_desc')->nullable()->after('short_desc');
            }

            // Make sure is_active exists
            if (!Schema::hasColumn('destinations', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('long_desc');
            }

            // created_at / updated_at
            if (!Schema::hasColumn('destinations', 'created_at') || !Schema::hasColumn('destinations', 'updated_at')) {
                $table->timestamps();
            }
        });

        // ✅ Copy hero_image into image_path if present (keeps old data)
        if (Schema::hasColumn('destinations', 'hero_image') && Schema::hasColumn('destinations', 'image_path')) {
            DB::statement("
                UPDATE destinations
                SET image_path = hero_image
                WHERE (image_path IS NULL OR image_path = '')
                  AND hero_image IS NOT NULL AND hero_image <> ''
            ");
        }

        // ✅ Add index if missing
        try {
            DB::statement("ALTER TABLE destinations ADD INDEX idx_category_active (category, is_active)");
        } catch (\Throwable $e) {
            // ignore if index already exists
        }
    }

    public function down(): void
    {
        // We won't drop existing table to avoid data loss
        // If you want, uncomment below:
        // Schema::dropIfExists('destinations');
    }
};