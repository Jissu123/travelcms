<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('package_gallery_images')) {
            return;
        }

        Schema::table('package_gallery_images', function (Blueprint $table) {
            if (!Schema::hasColumn('package_gallery_images', 'media_type')) {
                $table->string('media_type', 20)->default('image')->after('title');
            }

            if (!Schema::hasColumn('package_gallery_images', 'poster_path')) {
                $table->string('poster_path')->nullable()->after('image_path');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('package_gallery_images')) {
            return;
        }

        Schema::table('package_gallery_images', function (Blueprint $table) {
            if (Schema::hasColumn('package_gallery_images', 'poster_path')) {
                $table->dropColumn('poster_path');
            }

            if (Schema::hasColumn('package_gallery_images', 'media_type')) {
                $table->dropColumn('media_type');
            }
        });
    }
};