<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('home_sections')) {
            return; // already exists
        }

Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key',60)->unique();
            $table->string('kicker',120)->nullable();
            $table->string('title',180)->nullable();
            $table->string('subtitle',220)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_sections');
    }
};

