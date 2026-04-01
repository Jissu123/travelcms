<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_sliders', function (Blueprint $table) {
            if (!Schema::hasColumn('home_sliders', 'variant')) {
                $table->string('variant', 50)->default('circle')->after('subtitle');
            }
        });
    }

    public function down(): void
    {
        Schema::table('home_sliders', function (Blueprint $table) {
            if (Schema::hasColumn('home_sliders', 'variant')) {
                $table->dropColumn('variant');
            }
        });
    }
};