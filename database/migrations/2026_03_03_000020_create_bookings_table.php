<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            return; // already exists
        }

Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_ref',60)->unique();
            $table->string('customer_name',120)->nullable();
            $table->string('customer_phone',40)->nullable();
            $table->string('service_type',30)->default('package');
            $table->string('status',30)->default('new');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

