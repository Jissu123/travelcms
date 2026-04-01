<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'total_days')) {
                $table->unsignedInteger('total_days')->default(1)->after('duration_text');
            }

            if (!Schema::hasColumn('packages', 'exclusions')) {
                $table->longText('exclusions')->nullable()->after('inclusions');
            }

            if (!Schema::hasColumn('packages', 'summary_text')) {
                $table->longText('summary_text')->nullable()->after('itinerary');
            }

            if (!Schema::hasColumn('packages', 'daily_plans')) {
                $table->json('daily_plans')->nullable()->after('summary_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            foreach (['daily_plans', 'summary_text', 'exclusions', 'total_days'] as $column) {
                if (Schema::hasColumn('packages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};