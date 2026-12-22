<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master Periode / Semester Wisuda
        Schema::create('graduation_periods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 120);
            $table->string('academic_year', 20);
            $table->string('semester', 15); // ganjil | genap
            $table->dateTime('submission_open_at')->nullable();
            $table->dateTime('submission_close_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('gdrive_folder_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'academic_year']);
        });

        // Master Program Studi
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->nullable()->unique();
            $table->string('name', 150);
            $table->foreignId('education_level_id')->nullable()->constrained('education_levels')->nullOnDelete();
            $table->string('degree_label', 20); // D3, D4, S1, S2, S3
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'degree_label']);
        });

        // Master Jenis Dokumen Dinamis (Wisuda & Pengambilan Ijazah)
        Schema::create('requirement_documents', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->string('stage', 20)->default('wisuda'); // wisuda | ijazah | both
            $table->string('submission_type', 30)->default('upload_only'); // upload_only | hardcopy_only | upload_and_hardcopy
            $table->string('condition_type', 20)->default('always'); // always | rpl_only | optional
            $table->json('metadata_fields')->nullable(); // [{key, label, type, required, placeholder}]
            $table->boolean('requires_admin_signature')->default(false);
            $table->foreignId('default_signatory_id')->nullable()->constrained('signatories')->nullOnDelete();
            $table->string('template_path')->nullable();
            $table->string('template_original_name')->nullable();
            $table->string('allowed_mimes', 100)->default('pdf,jpg,jpeg,png');
            $table->unsignedTinyInteger('max_size_mb')->default(2);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['stage', 'is_active', 'sort_order']);
        });

        // Master Template Dokumen (Unduhan Mandiri Mahasiswa)
        Schema::create('graduation_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('stage', 20)->default('general'); // wisuda | ijazah | both | general
            $table->foreignId('requirement_document_id')->nullable()->constrained('requirement_documents')->nullOnDelete();
            $table->string('file_path');
            $table->string('original_filename');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['stage', 'is_active']);
        });

        // Akun & Profil Mahasiswa (Terpisah dari tabel users admin)
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 30)->unique();
            $table->string('name', 150);
            $table->string('email', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('gender', 10)->nullable(); // L | P
            $table->foreignId('study_program_id')->nullable()->constrained('study_programs')->nullOnDelete();
            $table->string('degree_level', 20)->nullable();
            $table->foreignId('graduation_period_id')->nullable()->constrained('graduation_periods')->nullOnDelete();
            $table->date('graduation_date')->nullable();
            $table->string('entry_type', 20)->nullable(); // reguler | rpl | pindahan
            $table->text('thesis_title')->nullable();

            $table->string('password');
            $table->rememberToken();
            $table->boolean('must_change_password')->default(true);
            $table->timestamp('profile_completed_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('gdrive_folder_id')->nullable();

            // Status Tahap 1: Pemberkasan Wisuda
            $table->string('wisuda_status', 30)->default('draft');
            $table->timestamp('wisuda_finalized_at')->nullable();
            $table->foreignId('wisuda_finalized_by')->nullable()->constrained('users')->nullOnDelete();

            // Status Tahap 2: Pengambilan Ijazah
            $table->string('ijazah_status', 30)->default('draft');
            $table->timestamp('ijazah_finalized_at')->nullable();
            $table->foreignId('ijazah_finalized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ijazah_receipt_code', 40)->nullable()->unique();
            $table->timestamp('ijazah_picked_up_at')->nullable();
            $table->foreignId('ijazah_handover_by')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['graduation_period_id', 'study_program_id']);
            $table->index(['wisuda_status', 'ijazah_status']);
            $table->index('is_active');
        });

        // Unggahan & Verifikasi Dokumen Mahasiswa (Single Source of Truth untuk Wisuda & Ijazah)
        Schema::create('student_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('requirement_document_id')->constrained('requirement_documents')->cascadeOnDelete();

            // Storage & Google Drive Sync
            $table->string('local_temp_path')->nullable();
            $table->string('gdrive_file_id')->nullable();
            $table->string('gdrive_web_view_link')->nullable();
            $table->string('original_filename')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->string('sync_status', 20)->default('none'); // none | pending | synced | failed
            $table->text('sync_error')->nullable();

            // Metadata Tambahan (mis. nama jurnal & link jurnal)
            $table->json('metadata')->nullable();

            // Verifikasi Softcopy (File Upload)
            $table->string('softcopy_status', 30)->default('not_uploaded');
            $table->text('softcopy_note')->nullable();
            $table->foreignId('softcopy_verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('softcopy_verified_at')->nullable();

            // Verifikasi Hardcopy (Berkas Fisik)
            $table->string('hardcopy_status', 30)->default('not_submitted');
            $table->text('hardcopy_note')->nullable();
            $table->foreignId('hardcopy_verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('hardcopy_verified_at')->nullable();

            // TTD Digital Admin (Studio TTD)
            $table->boolean('is_signed')->default(false);
            $table->foreignId('signed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('signatory_id')->nullable()->constrained('signatories')->nullOnDelete();
            $table->timestamp('signed_at')->nullable();

            $table->timestamp('uploaded_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'requirement_document_id'], 'student_doc_unique');
            $table->index(['softcopy_status', 'hardcopy_status']);
            $table->index('sync_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_submissions');
        Schema::dropIfExists('students');
        Schema::dropIfExists('graduation_templates');
        Schema::dropIfExists('requirement_documents');
        Schema::dropIfExists('study_programs');
        Schema::dropIfExists('graduation_periods');
    }
};
