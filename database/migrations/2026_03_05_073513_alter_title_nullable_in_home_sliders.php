<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // pehle NULL titles ko blank string se fill karo
        DB::table('home_sliders')->whereNull('title')->update([
            'title' => ''
        ]);

        Schema::table('home_sliders', function (Blueprint $table) {
            $table->string('title')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('home_sliders')->whereNull('title')->update([
            'title' => ''
        ]);

        Schema::table('home_sliders', function (Blueprint $table) {
            $table->string('title')->nullable(false)->default('')->change();
        });
    }
};