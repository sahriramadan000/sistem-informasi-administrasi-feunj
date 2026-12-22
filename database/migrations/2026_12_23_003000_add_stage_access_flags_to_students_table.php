<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'wisuda_enabled')) {
                $table->boolean('wisuda_enabled')->default(true)->after('is_active');
            }
            if (!Schema::hasColumn('students', 'ijazah_enabled')) {
                $table->boolean('ijazah_enabled')->default(false)->after('wisuda_enabled');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'ijazah_enabled')) {
                $table->dropColumn('ijazah_enabled');
            }
            if (Schema::hasColumn('students', 'wisuda_enabled')) {
                $table->dropColumn('wisuda_enabled');
            }
        });
    }
};
