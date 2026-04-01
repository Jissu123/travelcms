<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('email', 150);
            $table->string('phone', 30);
            $table->string('country_code', 10)->nullable();
            $table->unsignedBigInteger('destination_id')->nullable();
            $table->string('destination_name', 160)->nullable();
            $table->string('package_name', 255)->nullable();
            $table->string('source_page', 255)->nullable();
            $table->string('form_type', 50)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};