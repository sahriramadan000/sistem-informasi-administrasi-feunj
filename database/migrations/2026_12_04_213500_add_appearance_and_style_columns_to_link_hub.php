<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('link_pages', function (Blueprint $table) {
            if (!Schema::hasColumn('link_pages', 'appearance')) {
                $table->json('appearance')->nullable()->after('accent_color');
            }
        });

        Schema::table('link_items', function (Blueprint $table) {
            if (!Schema::hasColumn('link_items', 'style_options')) {
                $table->json('style_options')->nullable()->after('badge_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('link_pages', function (Blueprint $table) {
            if (Schema::hasColumn('link_pages', 'appearance')) {
                $table->dropColumn('appearance');
            }
        });

        Schema::table('link_items', function (Blueprint $table) {
            if (Schema::hasColumn('link_items', 'style_options')) {
                $table->dropColumn('style_options');
            }
        });
    }
};
