<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create fresh if missing
        if (!Schema::hasTable('packages')) {
            Schema::create('packages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('destination_id')->constrained('destinations')->cascadeOnDelete();
                $table->string('title', 180);
                $table->string('slug', 220)->unique();

                $table->integer('duration_days')->default(1);
                $table->integer('duration_nights')->default(1);

                $table->decimal('price', 12, 2)->default(0);
                $table->string('currency', 10)->default('INR');

                $table->boolean('featured')->default(false);
                $table->boolean('popular')->default(false);

                $table->string('image_path', 240)->nullable();
                $table->longText('inclusions')->nullable();
                $table->longText('exclusions')->nullable();
                $table->longText('itinerary')->nullable();

                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['popular','featured','is_active'], 'idx_flags');
            });

            return;
        }

        // Upgrade existing safely
        Schema::table('packages', function (Blueprint $table) {

            if (!Schema::hasColumn('packages', 'destination_id')) {
                // if old schema not having FK, add it nullable then you can backfill
                $table->unsignedBigInteger('destination_id')->nullable()->after('slug');
            }

            if (!Schema::hasColumn('packages', 'price')) {
                $table->decimal('price', 12, 2)->default(0)->after('duration_days');
            }
            if (!Schema::hasColumn('packages', 'currency')) {
                $table->string('currency', 10)->default('INR')->after('price');
            }
            if (!Schema::hasColumn('packages', 'featured')) {
                $table->boolean('featured')->default(false)->after('currency');
            }
            if (!Schema::hasColumn('packages', 'popular')) {
                $table->boolean('popular')->default(false)->after('featured');
            }
            if (!Schema::hasColumn('packages', 'image_path')) {
                $table->string('image_path', 240)->nullable()->after('popular');
            }
            if (!Schema::hasColumn('packages', 'inclusions')) {
                $table->longText('inclusions')->nullable()->after('image_path');
            }
            if (!Schema::hasColumn('packages', 'exclusions')) {
                $table->longText('exclusions')->nullable()->after('inclusions');
            }
            if (!Schema::hasColumn('packages', 'itinerary')) {
                $table->longText('itinerary')->nullable()->after('exclusions');
            }
            if (!Schema::hasColumn('packages', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('itinerary');
            }

            if (!Schema::hasColumn('packages', 'created_at') || !Schema::hasColumn('packages', 'updated_at')) {
                $table->timestamps();
            }
        });

        // Index (ignore if exists)
        try {
            DB::statement("ALTER TABLE packages ADD INDEX idx_flags (popular, featured, is_active)");
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        // Avoid dropping existing data
        // Schema::dropIfExists('packages');
    }
};