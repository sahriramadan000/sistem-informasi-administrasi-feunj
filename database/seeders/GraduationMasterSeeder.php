<?php

namespace Database\Seeders;

use App\Models\GraduationPeriod;
use App\Models\RequirementDocument;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

/**
 * Seeder awal Master Data Pemberkasan Wisuda & Pengambilan Ijazah FEB UNJ.
 * Idempotent (aman dijalankan berulang kali dengan updateOrCreate).
 */
class GraduationMasterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Contoh Periode Aktif
        GraduationPeriod::updateOrCreate(
            ['code' => '124'],
            [
                'name' => 'Semester 124 (2025/2026 Genap)',
                'academic_year' => '2025/2026',
                'semester' => 'genap',
                'is_active' => true,
            ]
        );

        // 2. Master Program Studi FEB UNJ
        $programs = [
            ['code' => 'S1-AK', 'name' => 'Akuntansi', 'degree_label' => 'S1'],
            ['code' => 'S1-MNJ', 'name' => 'Manajemen', 'degree_label' => 'S1'],
            ['code' => 'S1-PE', 'name' => 'Pendidikan Ekonomi', 'degree_label' => 'S1'],
            ['code' => 'S1-PADP', 'name' => 'Pendidikan Administrasi Perkantoran', 'degree_label' => 'S1'],
            ['code' => 'S1-PAKT', 'name' => 'Pendidikan Akuntansi', 'degree_label' => 'S1'],
            ['code' => 'S1-PBIS', 'name' => 'Pendidikan Bisnis', 'degree_label' => 'S1'],
            ['code' => 'S1-BD', 'name' => 'Bisnis Digital', 'degree_label' => 'S1'],
            ['code' => 'D4-AP', 'name' => 'Administrasi Perkantoran Digital', 'degree_label' => 'D4'],
            ['code' => 'D4-ASP', 'name' => 'Akuntansi Sektor Publik', 'degree_label' => 'D4'],
            ['code' => 'D4-PD', 'name' => 'Pemasaran Digital', 'degree_label' => 'D4'],
            ['code' => 'S2-MNJ', 'name' => 'Manajemen', 'degree_label' => 'S2'],
            ['code' => 'S2-AK', 'name' => 'Akuntansi', 'degree_label' => 'S2'],
            ['code' => 'S2-PE', 'name' => 'Pendidikan Ekonomi', 'degree_label' => 'S2'],
            ['code' => 'S3-IM', 'name' => 'Ilmu Manajemen', 'degree_label' => 'S3'],
        ];

        foreach ($programs as $prog) {
            StudyProgram::updateOrCreate(
                ['code' => $prog['code']],
                [
                    'name' => $prog['name'],
                    'degree_label' => $prog['degree_label'],
                    'is_active' => true,
                ]
            );
        }

        // 3. Master 16 Jenis Dokumen Dinamis FEB UNJ (Wisuda & Pengambilan Ijazah)
        $documents = [
            [
                'code' => 'TT_KARYA_PERPUS_FEB',
                'name' => 'Bukti Tanda Terima Penyerahan Karya Akhir Perpustakaan FEB UNJ',
                'description' => 'Scan bukti tanda terima penyerahan Skripsi/Tesis/Disertasi dari Petugas Perpustakaan FEB UNJ.',
                'stage' => RequirementDocument::STAGE_BOTH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 1,
            ],
            [
                'code' => 'BEBAS_PINJAM_PERPUS_FEB',
                'name' => 'Surat Keterangan Bebas Pinjam Buku Perpustakaan FEB UNJ',
                'description' => 'Scan surat keterangan bebas pinjam buku dari Petugas Perpustakaan FEB UNJ.',
                'stage' => RequirementDocument::STAGE_BOTH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 2,
            ],
            [
                'code' => 'TT_KARYA_UPT_PERPUS',
                'name' => 'Bukti Tanda Terima Penyerahan Karya Akhir UPT Perpustakaan UNJ',
                'description' => 'Scan bukti tanda terima penyerahan Karya Akhir dari UPT Perpustakaan UNJ.',
                'stage' => RequirementDocument::STAGE_WISUDA,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 3,
            ],
            [
                'code' => 'BEBAS_PINJAM_UPT_PERPUS',
                'name' => 'Surat Keterangan Bebas Pinjam Buku UPT Perpustakaan UNJ',
                'description' => 'Scan surat keterangan bebas pinjam buku dari UPT Perpustakaan UNJ.',
                'stage' => RequirementDocument::STAGE_WISUDA,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 4,
            ],
            [
                'code' => 'PRA_TRANSKRIP_NILAI',
                'name' => 'Print Out Pra-Transkrip Nilai (TTD Lengkap)',
                'description' => 'Bukti telah menempuh minimal SKS dalam masa studi yang sudah ditandatangani lengkap.',
                'stage' => RequirementDocument::STAGE_BOTH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 5,
            ],
            [
                'code' => 'SERTIFIKAT_TOEP_TOEFL',
                'name' => 'Sertifikat TOEP UNJ / TOEFL UPT Bahasa UNJ',
                'description' => 'Apabila sertifikat berasal bukan dari UPT Bahasa UNJ, gabungkan lembar verifikasi dari penyelenggara dalam 1 file PDF.',
                'stage' => RequirementDocument::STAGE_BOTH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 6,
            ],
            [
                'code' => 'SERTIFIKAT_KOMPETENSI',
                'name' => 'Sertifikat Kompetensi Mahasiswa',
                'description' => 'Scan sertifikat kompetensi mahasiswa sesuai ketentuan program studi.',
                'stage' => RequirementDocument::STAGE_BOTH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 7,
            ],
            [
                'code' => 'KET_PUBLIKASI_JURNAL',
                'name' => 'Surat Keterangan Publikasi Jurnal Ilmiah (TTD Koordinator GPM)',
                'description' => 'Surat keterangan publikasi hasil Skripsi/Tesis/Disertasi dalam Jurnal Ilmiah. Wajib melengkapi Nama Jurnal dan Link Jurnal untuk kebutuhan akreditasi.',
                'stage' => RequirementDocument::STAGE_BOTH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => true,
                'metadata_fields' => [
                    [
                        'key' => 'nama_jurnal',
                        'label' => 'Nama Jurnal',
                        'type' => 'text',
                        'required' => true,
                        'placeholder' => 'Contoh: Jurnal Ilmiah Wahana Akuntansi',
                    ],
                    [
                        'key' => 'link_jurnal',
                        'label' => 'Link Jurnal (URL)',
                        'type' => 'url',
                        'required' => true,
                        'placeholder' => 'https://journal.unj.ac.id/...',
                    ],
                ],
                'sort_order' => 8,
            ],
            [
                'code' => 'FC_IJAZAH_TERAKHIR',
                'name' => 'Fotokopi Ijazah Terakhir',
                'description' => 'Scan ijazah pendidikan terakhir (SMA/SMK/D3/S1/S2 sesuai jenjang masuk).',
                'stage' => RequirementDocument::STAGE_WISUDA,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 9,
            ],
            [
                'code' => 'BUKTI_BAYAR_SIAKAD',
                'name' => 'Screenshot Bukti Pembayaran dari SIAKAD UNJ',
                'description' => 'Tangkapan layar status lunas pembayaran UKT/wisuda pada SIAKAD UNJ.',
                'stage' => RequirementDocument::STAGE_WISUDA,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 10,
            ],
            [
                'code' => 'SERTIFIKAT_SUPER_KEEPER',
                'name' => 'Sertifikat Super Keeper dari CDC',
                'description' => 'Sertifikat Super Keeper yang diterbitkan Career Development Center (CDC).',
                'stage' => RequirementDocument::STAGE_WISUDA,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 11,
            ],
            [
                'code' => 'KONTRAK_MK_EKUIVALENSI',
                'name' => 'Kontrak Mata Kuliah / Ekuivalensi (Khusus RPL / Pindahan)',
                'description' => 'Wajib dilampirkan bagi mahasiswa jalur RPL atau Pindahan.',
                'stage' => RequirementDocument::STAGE_WISUDA,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_RPL_ONLY,
                'requires_admin_signature' => false,
                'sort_order' => 12,
            ],
            [
                'code' => 'PEMBERKASAN_ONLINE_SIAKAD',
                'name' => 'Pemberkasan Online dari SIAKAD UNJ (4 Form)',
                'description' => 'Berkas fisik (hardcopy) 4 form pemberkasan online SIAKAD UNJ diserahkan langsung ke loket akademik FEB UNJ untuk diverifikasi admin.',
                'stage' => RequirementDocument::STAGE_WISUDA,
                'submission_type' => RequirementDocument::TYPE_HARDCOPY_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 13,
            ],
            [
                'code' => 'KET_TRACER_STUDY',
                'name' => 'Surat Keterangan Pengisian Tracer Study (+ Screenshot)',
                'description' => 'Bukti pengisian Tracer Study UNJ beserta screenshot hasil pengisian.',
                'stage' => RequirementDocument::STAGE_IJAZAH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => true,
                'sort_order' => 14,
            ],
            [
                'code' => 'KET_BEKERJA',
                'name' => 'Surat Keterangan Bekerja / Belum Bekerja',
                'description' => 'Surat keterangan status pekerjaan saat ini.',
                'stage' => RequirementDocument::STAGE_IJAZAH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 15,
            ],
            [
                'code' => 'SURAT_PERNYATAAN_IJAZAH',
                'name' => 'Surat Pernyataan Pengambilan Ijazah',
                'description' => 'Unduh template Surat Pernyataan, isi lengkap, tandatangani, lalu unggah kembali.',
                'stage' => RequirementDocument::STAGE_IJAZAH,
                'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
                'condition_type' => RequirementDocument::CONDITION_ALWAYS,
                'requires_admin_signature' => false,
                'sort_order' => 16,
            ],
        ];

        foreach ($documents as $doc) {
            RequirementDocument::updateOrCreate(
                ['code' => $doc['code']],
                array_merge([
                    'metadata_fields' => null,
                    'allowed_mimes' => 'pdf,jpg,jpeg,png',
                    'max_size_mb' => 2,
                    'is_active' => true,
                ], $doc)
            );
        }
    }
}
