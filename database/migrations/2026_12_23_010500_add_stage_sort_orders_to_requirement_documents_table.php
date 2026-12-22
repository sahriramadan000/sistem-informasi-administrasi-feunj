<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requirement_documents', function (Blueprint $table) {
            if (!Schema::hasColumn('requirement_documents', 'wisuda_sort_order')) {
                $table->unsignedSmallInteger('wisuda_sort_order')->default(0)->after('sort_order');
            }
            if (!Schema::hasColumn('requirement_documents', 'ijazah_sort_order')) {
                $table->unsignedSmallInteger('ijazah_sort_order')->default(0)->after('wisuda_sort_order');
            }
        });

        // Inisialisasi urutan awal per tahap berdasarkan sort_order yang sudah ada
        $wisudaDocs = DB::table('requirement_documents')
            ->whereIn('stage', ['wisuda', 'both'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id');
        foreach ($wisudaDocs as $idx => $id) {
            DB::table('requirement_documents')->where('id', $id)->update(['wisuda_sort_order' => $idx + 1]);
        }

        $ijazahDocs = DB::table('requirement_documents')
            ->whereIn('stage', ['ijazah', 'both'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id');
        foreach ($ijazahDocs as $idx => $id) {
            DB::table('requirement_documents')->where('id', $id)->update(['ijazah_sort_order' => $idx + 1]);
        }
    }

    public function down(): void
    {
        Schema::table('requirement_documents', function (Blueprint $table) {
            if (Schema::hasColumn('requirement_documents', 'ijazah_sort_order')) {
                $table->dropColumn('ijazah_sort_order');
            }
            if (Schema::hasColumn('requirement_documents', 'wisuda_sort_order')) {
                $table->dropColumn('wisuda_sort_order');
            }
        });
    }
};
