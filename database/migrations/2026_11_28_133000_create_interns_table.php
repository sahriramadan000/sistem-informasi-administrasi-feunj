<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interns', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('student_id_number', 60)->nullable();
            $table->string('school_name', 180);
            $table->string('major', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('placement_unit', 150);
            $table->string('supervisor_name', 150)->nullable();
            $table->string('supervisor_nip', 60)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_cancelled')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['start_date', 'end_date', 'is_cancelled']);
            $table->index('placement_unit');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interns');
    }
};
