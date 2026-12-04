<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel modul Link Hub (Multi-Halaman Bio Link) dan izin user can_access_link_hub.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'can_access_link_hub')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('can_access_link_hub')
                    ->default(false)
                    ->after('can_access_interns');
            });
        }

        if (!Schema::hasTable('link_pages')) {
            Schema::create('link_pages', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 100)->unique();
                $table->string('title', 160);
                $table->text('bio')->nullable();
                $table->string('avatar_path', 255)->nullable();
                $table->string('theme', 40)->default('unj_official');
                $table->string('accent_color', 20)->default('#FF4D00');
                $table->boolean('show_verified_badge')->default(true);
                $table->string('pin_hash', 255)->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('view_count')->default(0);
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('link_items')) {
            Schema::create('link_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('link_page_id')->constrained('link_pages')->cascadeOnDelete();
                $table->string('type', 20)->default('link');
                $table->string('label', 180);
                $table->string('subtitle', 220)->nullable();
                $table->string('url', 1000)->nullable();
                $table->string('icon', 40)->nullable();
                $table->string('badge_text', 30)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('ends_at')->nullable();
                $table->unsignedBigInteger('click_count')->default(0);
                $table->timestamps();

                $table->index(['link_page_id', 'sort_order']);
            });
        }

        if (!Schema::hasTable('link_page_daily_stats')) {
            Schema::create('link_page_daily_stats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('link_page_id')->constrained('link_pages')->cascadeOnDelete();
                $table->date('stat_date');
                $table->unsignedBigInteger('views')->default(0);
                $table->unsignedBigInteger('clicks')->default(0);
                $table->timestamps();

                $table->unique(['link_page_id', 'stat_date'], 'link_page_daily_stats_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('link_page_daily_stats');
        Schema::dropIfExists('link_items');
        Schema::dropIfExists('link_pages');

        if (Schema::hasColumn('users', 'can_access_link_hub')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('can_access_link_hub');
            });
        }
    }
};
