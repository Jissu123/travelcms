<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('currencies')) return;

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();      // INR, USD, AED
            $table->string('name', 60)->nullable();
            $table->string('symbol', 10)->nullable();  // ₹, $, AED
            $table->decimal('rate_to_inr', 12, 6)->default(1); // 1 UNIT = X INR
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Schema::dropIfExists('currencies');
    }
};