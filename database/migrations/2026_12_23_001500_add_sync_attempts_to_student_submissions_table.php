<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('student_submissions', 'sync_attempts')) {
                $table->unsignedTinyInteger('sync_attempts')->default(0)->after('sync_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_submissions', function (Blueprint $table) {
            if (Schema::hasColumn('student_submissions', 'sync_attempts')) {
                $table->dropColumn('sync_attempts');
            }
        });
    }
};
