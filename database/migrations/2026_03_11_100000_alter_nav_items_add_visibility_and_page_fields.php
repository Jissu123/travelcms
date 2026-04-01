<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nav_items', function (Blueprint $table) {
            if (!Schema::hasColumn('nav_items', 'link_type')) {
                $table->string('link_type', 20)->default('route')->after('label'); // route, url, page
            }

            if (!Schema::hasColumn('nav_items', 'show_in_header')) {
                $table->boolean('show_in_header')->default(true)->after('open_new_tab');
            }

            if (!Schema::hasColumn('nav_items', 'show_in_footer')) {
                $table->boolean('show_in_footer')->default(false)->after('show_in_header');
            }

            if (!Schema::hasColumn('nav_items', 'footer_group')) {
                $table->string('footer_group', 50)->nullable()->after('show_in_footer'); // explore, destinations, legal
            }

            if (!Schema::hasColumn('nav_items', 'page_title')) {
                $table->string('page_title')->nullable()->after('footer_group');
            }

            if (!Schema::hasColumn('nav_items', 'page_slug')) {
                $table->string('page_slug')->nullable()->unique()->after('page_title');
            }

            if (!Schema::hasColumn('nav_items', 'page_content')) {
                $table->longText('page_content')->nullable()->after('page_slug');
            }
        });
    }

    public function down(): void
    {
        Schema::table('nav_items', function (Blueprint $table) {
            $drop = [];

            foreach ([
                'link_type',
                'show_in_header',
                'show_in_footer',
                'footer_group',
                'page_title',
                'page_slug',
                'page_content'
            ] as $col) {
                if (Schema::hasColumn('nav_items', $col)) {
                    $drop[] = $col;
                }
            }

            if (Schema::hasColumn('nav_items', 'page_slug')) {
                try {
                    $table->dropUnique(['page_slug']);
                } catch (\Throwable $e) {
                }
            }

            if (!empty($drop)) {
                $table->dropColumn($drop);
            }
        });
    }
};