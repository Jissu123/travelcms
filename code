<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_enquiries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('package_id')
                ->constrained('packages')
                ->cascadeOnDelete();

            $table->foreignId('destination_id')
                ->nullable()
                ->constrained('destinations')
                ->nullOnDelete();

            $table->string('full_name');
            $table->string('email');
            $table->string('country_code', 10)->default('+91');
            $table->string('phone', 30);
            $table->date('travel_date')->nullable();
            $table->unsignedInteger('traveller_count')->default(1);
            $table->text('message')->nullable();
            $table->string('status', 30)->default('new');

            $table->timestamps();

            $table->index(['package_id', 'status']);
            $table->index(['destination_id']);
            $table->index(['travel_date']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_enquiries');
    }
};