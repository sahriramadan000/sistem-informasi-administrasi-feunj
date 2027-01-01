<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan penanda Kop Surat khusus Tanda Terima Ijazah (single-active)
     * dan tabel counter anti-tabrakan untuk kode TTI-{YYYY}-{PERIODE}-{MMM}-{NNNN}.
     */
    public function up(): void
    {
        if (Schema::hasTable('studio_letterheads') && !Schema::hasColumn('studio_letterheads', 'use_for_ijazah_receipt')) {
            Schema::table('studio_letterheads', function (Blueprint $table) {
                $table->boolean('use_for_ijazah_receipt')
                    ->default(false)
                    ->after('is_active');
                $table->index('use_for_ijazah_receipt');
            });
        }

        if (!Schema::hasTable('graduation_receipt_sequences')) {
            Schema::create('graduation_receipt_sequences', function (Blueprint $table) {
                $table->id();
                $table->string('prefix', 32)->unique();
                $table->unsignedInteger('last_number')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('graduation_receipt_sequences');

        if (Schema::hasTable('studio_letterheads') && Schema::hasColumn('studio_letterheads', 'use_for_ijazah_receipt')) {
            Schema::table('studio_letterheads', function (Blueprint $table) {
                $table->dropIndex(['use_for_ijazah_receipt']);
                $table->dropColumn('use_for_ijazah_receipt');
            });
        }
    }
};
