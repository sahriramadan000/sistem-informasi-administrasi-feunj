<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intern_schools', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180)->unique();
            $table->string('type', 40)->nullable();
            $table->timestamps();
        });

        Schema::create('intern_placements', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('supervisor_name', 150)->nullable();
            $table->string('supervisor_nip', 60)->nullable();
            $table->timestamps();
        });

        Schema::table('interns', function (Blueprint $table) {
            $table->foreignId('intern_school_id')->nullable()->after('student_id_number')
                ->constrained('intern_schools')->nullOnDelete();
            $table->foreignId('intern_placement_id')->nullable()->after('phone')
                ->constrained('intern_placements')->nullOnDelete();
            $table->json('active_months')->nullable()->after('end_date');
        });
    }

    public function down(): void
    {
        Schema::table('interns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('intern_school_id');
            $table->dropConstrainedForeignId('intern_placement_id');
            $table->dropColumn('active_months');
        });

        Schema::dropIfExists('intern_placements');
        Schema::dropIfExists('intern_schools');
    }
};
