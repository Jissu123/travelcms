<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('enquiries')) {
            return; // already exists
        }

Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name',120);
            $table->string('email',180)->nullable();
            $table->string('phone',40);
            $table->string('message',2000)->nullable();
            $table->string('source',40)->default('contact');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};

