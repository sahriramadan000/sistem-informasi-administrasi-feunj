<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('link_items', function (Blueprint $table) {
            if (!Schema::hasColumn('link_items', 'parent_id')) {
                $table->foreignId('parent_id')
                    ->nullable()
                    ->after('link_page_id')
                    ->constrained('link_items')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('link_items', function (Blueprint $table) {
            if (Schema::hasColumn('link_items', 'parent_id')) {
                $table->dropForeign(['parent_id']);
                $table->dropColumn('parent_id');
            }
        });
    }
};
