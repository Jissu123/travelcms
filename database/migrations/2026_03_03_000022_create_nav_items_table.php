<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('nav_items')) return;

        Schema::create('nav_items', function (Blueprint $table) {
            $table->id();
            $table->string('label', 60);
            $table->string('route_name', 100)->nullable();
            $table->string('url', 240)->nullable();
            $table->string('icon_class', 60)->default('bi-circle');
            $table->string('badge_text', 20)->nullable();
            $table->string('badge_variant', 20)->default('success');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('open_new_tab')->default(false);
            $table->timestamps();

            $table->index(['is_active','sort_order']);
        });
    }

    public function down(): void
    {
        // Schema::dropIfExists('nav_items');
    }
};