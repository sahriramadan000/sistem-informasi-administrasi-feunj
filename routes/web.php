<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\Master\ClassificationLetterController;
use App\Http\Controllers\Master\LetterTypeController;
use App\Http\Controllers\Master\SignatoryController;
use App\Http\Controllers\Master\LetterPurposeController;
use App\Http\Controllers\Master\RoomController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\LetterImportController;
use App\Http\Controllers\Admin\ErrorLogController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\GoogleDriveSettingController;
use App\Http\Controllers\CertificateStudioController;
use App\Http\Controllers\Master\CertificateStampController;
use App\Http\Controllers\Master\StudioLetterheadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ModuleSwitcherController;
use App\Http\Controllers\Master\EducationLevelController;
use App\Http\Controllers\LegalisirDashboardController;
use App\Http\Controllers\LegalizationController;
use App\Http\Controllers\LegalizationImportController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\RoomReservationController;
use App\Http\Controllers\LetterArchiveController;
use App\Http\Controllers\ToolsController;
use App\Http\Controllers\InternController;
use App\Http\Controllers\LinkHubController;
use App\Http\Controllers\PublicLinkHubController;
use App\Http\Controllers\PersistentMediaController;
use App\Http\Controllers\Graduation\GraduationDashboardController;
use App\Http\Controllers\Graduation\GraduationPeriodController;
use App\Http\Controllers\Graduation\StudyProgramController;
use App\Http\Controllers\Graduation\RequirementDocumentController;
use App\Http\Controllers\Graduation\StudentManagementController;
use App\Http\Controllers\Graduation\GraduationVerificationController;
use App\Http\Controllers\Graduation\GraduationSigningStudioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Authentication Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->middleware('throttle:login');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Public Legal Pages (Google OAuth Consent Screen & Public Info)
Route::view('privacy-policy', 'legal.privacy-policy')->name('privacy-policy');
Route::view('terms-of-service', 'legal.terms-of-service')->name('terms-of-service');

// Module Switcher (Landing Page)
Route::get('/', [ModuleSwitcherController::class, 'index'])->name('switcher');

// Dashboard Surat
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Route Legalisir
Route::prefix('legalisir')->name('legalizations.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [LegalisirDashboardController::class, 'index'])->name('dashboard');
});
Route::get('legalizations/export', [LegalizationController::class, 'export'])->name('legalizations.export')->middleware(['auth']);
Route::get('legalizations/import/template', [LegalizationImportController::class, 'template'])->name('legalizations.import.template')->middleware(['auth', 'role:admin,operator']);
Route::post('legalizations/import', [LegalizationImportController::class, 'import'])->name('legalizations.import')->middleware(['auth', 'role:admin,operator']);
Route::resource('legalizations', LegalizationController::class);

// Route Peminjaman Ruang
Route::get('room-reservations/public-display', [RoomReservationController::class, 'publicDisplay'])->name('room-reservations.public-display');

Route::prefix('room-reservations')->name('room-reservations.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [RoomReservationController::class, 'dashboard'])->name('dashboard');
});
Route::resource('room-reservations', RoomReservationController::class)->middleware(['auth']);

// Master Data Routes (Middleware di Controller)
Route::prefix('master')->name('master.')->group(function () {
    Route::resource('education-levels', EducationLevelController::class)->except(['show']);
    Route::resource('classification-letters', ClassificationLetterController::class);
    Route::get('classification-letters-template/download', [ClassificationLetterController::class, 'downloadTemplate'])->name('classification-letters.download-template');
    Route::post('classification-letters-import', [ClassificationLetterController::class, 'import'])->name('classification-letters.import');
    
    Route::resource('letter-types', LetterTypeController::class);
    Route::post('letter-types/{letterType}/toggle-requires-purpose', [LetterTypeController::class, 'toggleRequiresPurpose'])->name('letter-types.toggle-requires-purpose');
    Route::post('letter-types/{letterType}/toggle-requires-drive-archive', [LetterTypeController::class, 'toggleRequiresDriveArchive'])->name('letter-types.toggle-requires-drive-archive');
    Route::post('letter-types/{letterType}/toggle-is-certificate', [LetterTypeController::class, 'toggleIsCertificate'])->name('letter-types.toggle-is-certificate');
    Route::post('letter-types/{letterType}/toggle-supports-letter-studio', [LetterTypeController::class, 'toggleSupportsLetterStudio'])->name('letter-types.toggle-supports-letter-studio');
    
    Route::resource('signatories', SignatoryController::class);
    Route::resource('certificate-stamps', CertificateStampController::class)->except(['create', 'edit', 'show']);
    Route::resource('studio-letterheads', StudioLetterheadController::class)->except(['create', 'edit', 'show']);
    Route::post('studio-letterheads/{studioLetterhead}/toggle-receipt-default', [StudioLetterheadController::class, 'toggleReceiptDefault'])->name('studio-letterheads.toggle-receipt-default');
    Route::resource('letter-purposes', LetterPurposeController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('room-groups', \App\Http\Controllers\Master\RoomGroupController::class);
    Route::resource('users', UserController::class);
});

// Letter Routes (Middleware di Controller)
Route::get('letters/import/template', [LetterImportController::class, 'template'])->name('letters.import.template')->middleware(['auth', 'role:admin,operator']);
Route::post('letters/import', [LetterImportController::class, 'import'])->name('letters.import')->middleware(['auth', 'role:admin,operator']);
Route::post('letters/{letter}/archive-link', [LetterController::class, 'updateArchiveLink'])->name('letters.update-archive-link')->middleware(['auth', 'role:admin,operator']);
Route::get('letters/{letter}/certificate-studio', [CertificateStudioController::class, 'show'])->name('letters.certificate-studio')->middleware(['auth', 'role:admin,operator']);
Route::post('letters/{letter}/certificate-studio/log-export', [CertificateStudioController::class, 'logExport'])->name('letters.certificate-studio.log-export')->middleware(['auth', 'role:admin,operator']);
Route::post('certificate-studio/quick-asset', [CertificateStudioController::class, 'uploadQuickAsset'])->name('certificate-studio.quick-asset')->middleware(['auth', 'role:admin,operator']);
Route::get('studio/assets/signature-preview/{signatory}', [CertificateStudioController::class, 'previewSignature'])->name('studio.signature-preview')->middleware(['auth', 'role:admin,operator']);
Route::post('certificate-studio/stamp-signatures', [CertificateStudioController::class, 'stampSignatures'])->name('certificate-studio.stamp-signatures')->middleware(['auth', 'role:admin,operator']);
Route::post('certificate-studio/convert-word', [CertificateStudioController::class, 'convertUniversityWord'])->name('certificate-studio.convert-word')->middleware(['auth', 'role:admin,operator', 'throttle:20,1']);
Route::post('certificate-studio/presets', [CertificateStudioController::class, 'savePreset'])->name('certificate-studio.presets.store')->middleware(['auth', 'role:admin,operator']);
Route::delete('certificate-studio/presets/{preset}', [CertificateStudioController::class, 'deletePreset'])->name('certificate-studio.presets.destroy')->middleware(['auth', 'role:admin,operator']);
Route::resource('letters', LetterController::class);

// Arsip Digital Routes
Route::prefix('letter-archives')->name('letter-archives.')->middleware(['auth'])->group(function () {
    Route::get('/', [LetterArchiveController::class, 'index'])->name('index');
});

// Modul Arsip Digital (Dedicated Read-Only Portal)
Route::prefix('archives')->name('archives.')->middleware(['auth'])->group(function () {
    Route::get('/', [LetterArchiveController::class, 'portal'])->name('index');
});

// Modul Tools Administrasi (Dapat diakses seluruh pengguna terautentikasi)
Route::prefix('tools')->name('tools.')->middleware(['auth'])->group(function () {
    Route::get('/', [ToolsController::class, 'index'])->name('index');
    Route::get('/qr-barcode', [ToolsController::class, 'qrBarcode'])->name('qr-barcode');
    Route::get('/pdf-image', [ToolsController::class, 'pdfImage'])->name('pdf-image');
    Route::get('/pdf-manager', [ToolsController::class, 'pdfManager'])->name('pdf-manager');
    Route::get('/admin-helper', [ToolsController::class, 'adminHelper'])->name('admin-helper');
    Route::get('/photo-studio', [ToolsController::class, 'photoStudio'])->name('photo-studio');
    Route::post('/log-activity', [ToolsController::class, 'logActivity'])->name('log-activity')->middleware('throttle:60,1');
});

// Modul Manajemen & Absensi Anak Magang
Route::prefix('interns')->name('interns.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [InternController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [InternController::class, 'index'])->name('index');
    Route::get('/template', [InternController::class, 'downloadInternTemplate'])->name('template');
    Route::post('/import', [InternController::class, 'importInterns'])->name('import');
    Route::post('/', [InternController::class, 'store'])->name('store');
    Route::put('/{intern}', [InternController::class, 'update'])->name('update');
    Route::delete('/{intern}', [InternController::class, 'destroy'])->name('destroy');
    Route::get('/schools', [InternController::class, 'schools'])->name('schools.index');
    Route::get('/schools/template', [InternController::class, 'downloadSchoolTemplate'])->name('schools.template');
    Route::post('/schools/import', [InternController::class, 'importSchools'])->name('schools.import');
    Route::post('/schools', [InternController::class, 'storeSchool'])->name('schools.store');
    Route::put('/schools/{school}', [InternController::class, 'updateSchool'])->name('schools.update');
    Route::delete('/schools/{school}', [InternController::class, 'destroySchool'])->name('schools.destroy');
    Route::get('/placements', [InternController::class, 'placements'])->name('placements.index');
    Route::get('/placements/template', [InternController::class, 'downloadPlacementTemplate'])->name('placements.template');
    Route::post('/placements/import', [InternController::class, 'importPlacements'])->name('placements.import');
    Route::post('/placements', [InternController::class, 'storePlacement'])->name('placements.store');
    Route::put('/placements/{placement}', [InternController::class, 'updatePlacement'])->name('placements.update');
    Route::delete('/placements/{placement}', [InternController::class, 'destroyPlacement'])->name('placements.destroy');
    Route::get('/attendance-preview', [InternController::class, 'attendancePreview'])->name('attendance-preview');
    Route::post('/log-export', [InternController::class, 'logExport'])->name('log-export')->middleware('throttle:60,1');
});

// Modul Link Hub — Pengelola (Izin per-user: can_access_link_hub atau Admin)
Route::prefix('link-hub')->name('link-hub.')->middleware(['auth'])->group(function () {
    Route::get('/', [LinkHubController::class, 'index'])->name('index');
    Route::get('/create', [LinkHubController::class, 'create'])->name('create');
    Route::post('/', [LinkHubController::class, 'store'])->name('store');
    Route::get('/{linkPage}/edit', [LinkHubController::class, 'edit'])->name('edit');
    Route::put('/{linkPage}', [LinkHubController::class, 'update'])->name('update');
    Route::post('/{linkPage}/duplicate', [LinkHubController::class, 'duplicate'])->name('duplicate');
    Route::delete('/{linkPage}', [LinkHubController::class, 'destroy'])->name('destroy');
    Route::get('/{linkPage}/analytics', [LinkHubController::class, 'analytics'])->name('analytics');
    Route::get('/{linkPage}/analytics/export', [LinkHubController::class, 'exportAnalytics'])->name('analytics.export');

    Route::post('/{linkPage}/items', [LinkHubController::class, 'storeItem'])->name('items.store');
    Route::put('/{linkPage}/items/{linkItem}', [LinkHubController::class, 'updateItem'])->name('items.update');
    Route::post('/{linkPage}/items/{linkItem}/toggle', [LinkHubController::class, 'toggleItem'])->name('items.toggle');
    Route::delete('/{linkPage}/items/{linkItem}', [LinkHubController::class, 'destroyItem'])->name('items.destroy');
    Route::post('/{linkPage}/items/reorder', [LinkHubController::class, 'reorderItems'])->name('items.reorder');
});

// Media unggahan persisten (Kop Surat, Stempel, TTD sementara, Avatar/Cover Link Hub)
Route::get('/media/persistent/{path}', [PersistentMediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.persistent');

// Halaman Publik Link Hub (Tanpa Login)
Route::get('/l/{slug}', [PublicLinkHubController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('link-hub.public.show');
Route::post('/l/{slug}/unlock', [PublicLinkHubController::class, 'unlock'])
    ->where('slug', '[a-z0-9-]+')
    ->middleware('throttle:10,1')
    ->name('link-hub.public.unlock');
Route::get('/l/{slug}/go/{linkItem}', [PublicLinkHubController::class, 'redirectItem'])
    ->where('slug', '[a-z0-9-]+')
    ->middleware('throttle:60,1')
    ->name('link-hub.public.go');

// Modul Pemberkasan Wisuda & Pengambilan Ijazah (SIADMIN — Izin: can_access_graduation atau Admin)
Route::prefix('graduation')->name('graduation.')->middleware(['auth'])->group(function () {
    Route::get('/', [GraduationDashboardController::class, 'index'])->name('dashboard');

    // Verifikasi Pemberkasan Wisuda, Pengambilan Ijazah & Export Akreditasi
    Route::get('/verifications', [GraduationVerificationController::class, 'index'])->name('verifications.index');
    Route::post('/verifications/sync-pending', [GraduationVerificationController::class, 'syncPendingDrive'])
        ->middleware('throttle:15,1')
        ->name('verifications.sync-pending');
    Route::get('/verifications/export', [GraduationVerificationController::class, 'exportAccreditation'])
        ->middleware('throttle:graduation-heavy')
        ->name('verifications.export');
    Route::get('/verifications/{student}', [GraduationVerificationController::class, 'show'])->name('verifications.show');
    Route::post('/submissions/{submission}/verify-softcopy', [GraduationVerificationController::class, 'verifySoftcopy'])->name('submissions.verify-softcopy');
    Route::post('/submissions/{submission}/unverify-softcopy', [GraduationVerificationController::class, 'unverifySoftcopy'])->name('submissions.unverify-softcopy');
    Route::post('/verifications/{student}/documents/{document}/verify-hardcopy', [GraduationVerificationController::class, 'verifyHardcopy'])->name('submissions.verify-hardcopy');
    Route::post('/verifications/{student}/documents/{document}/unverify-hardcopy', [GraduationVerificationController::class, 'unverifyHardcopy'])->name('submissions.unverify-hardcopy');
    Route::get('/submissions/{submission}/preview', [GraduationVerificationController::class, 'previewFile'])->name('submissions.preview');
    Route::post('/submissions/{submission}/sync-drive', [GraduationVerificationController::class, 'syncDriveNow'])->name('submissions.sync-drive');
    Route::post('/verifications/{student}/finalize-wisuda', [GraduationVerificationController::class, 'finalizeWisuda'])->name('verifications.finalize-wisuda');
    Route::post('/verifications/{student}/finalize-ijazah', [GraduationVerificationController::class, 'finalizeIjazah'])->name('verifications.finalize-ijazah');
    Route::post('/verifications/{student}/confirm-pickup', [GraduationVerificationController::class, 'confirmIjazahPickup'])->name('verifications.confirm-pickup');
    Route::post('/verifications/{student}/unlock/{stage}', [GraduationVerificationController::class, 'unlockStage'])->name('verifications.unlock');

    // Studio TTD Digital Dokumen Mahasiswa (Zero-Exposure -> Timpa & Hapus File Lama GDrive)
    Route::get('/studio/submissions/{submission}', [GraduationSigningStudioController::class, 'show'])->name('studio.show');
    Route::get('/studio/submissions/{submission}/source', [GraduationSigningStudioController::class, 'sourceFile'])->name('studio.source');
    Route::get('/studio/signature-preview/{signatory}', [GraduationSigningStudioController::class, 'previewSignature'])->name('studio.signature-preview');
    Route::post('/studio/quick-asset', [GraduationSigningStudioController::class, 'uploadQuickAsset'])
        ->middleware('throttle:graduation-heavy')
        ->name('studio.quick-asset');
    Route::post('/studio/submissions/{submission}/stamp', [GraduationSigningStudioController::class, 'stampPage'])
        ->middleware('throttle:graduation-heavy')
        ->name('studio.stamp');
    Route::post('/studio/submissions/{submission}/save', [GraduationSigningStudioController::class, 'saveSigned'])
        ->middleware('throttle:graduation-heavy')
        ->name('studio.save');

    // Manajemen Akun Mahasiswa (Import Excel, CRUD, & Bulk Aktivasi Tahap)
    Route::get('/students', [StudentManagementController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentManagementController::class, 'create'])->name('students.create');
    Route::get('/students/template', [StudentManagementController::class, 'downloadTemplate'])->name('students.template');
    Route::post('/students/import', [StudentManagementController::class, 'import'])
        ->middleware('throttle:graduation-heavy')
        ->name('students.import');
    Route::post('/students/bulk-stage', [StudentManagementController::class, 'bulkStage'])->name('students.bulk-stage');
    Route::post('/students', [StudentManagementController::class, 'store'])->name('students.store');
    Route::get('/students/{student}/edit', [StudentManagementController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentManagementController::class, 'update'])->name('students.update');
    Route::post('/students/{student}/reset-password', [StudentManagementController::class, 'resetPassword'])->name('students.reset-password');
    Route::post('/students/{student}/toggle', [StudentManagementController::class, 'toggleActive'])->name('students.toggle');

    // Master Semester / Periode (Zero-Delete: nonaktifkan via Edit)
    Route::get('/periods', [GraduationPeriodController::class, 'index'])->name('periods.index');
    Route::post('/periods', [GraduationPeriodController::class, 'store'])->name('periods.store');
    Route::put('/periods/{period}', [GraduationPeriodController::class, 'update'])->name('periods.update');

    // Master Data Khusus Admin (Program Studi, Jenis Dokumen, Template Dokumen — Zero-Delete)
    Route::middleware('role:admin')->group(function () {
        // Master Program Studi
        Route::get('/study-programs', [StudyProgramController::class, 'index'])->name('study-programs.index');
        Route::post('/study-programs', [StudyProgramController::class, 'store'])->name('study-programs.store');
        Route::put('/study-programs/{studyProgram}', [StudyProgramController::class, 'update'])->name('study-programs.update');

        // Master Jenis Dokumen Dinamis
        Route::get('/documents', [RequirementDocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/create', [RequirementDocumentController::class, 'create'])->name('documents.create');
        Route::post('/documents/reorder', [RequirementDocumentController::class, 'reorder'])->name('documents.reorder');
        Route::post('/documents', [RequirementDocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}/edit', [RequirementDocumentController::class, 'edit'])->name('documents.edit');
        Route::put('/documents/{document}', [RequirementDocumentController::class, 'update'])->name('documents.update');
        Route::post('/documents/{document}/toggle', [RequirementDocumentController::class, 'toggleActive'])->name('documents.toggle');
        Route::get('/documents/{document}/template', [RequirementDocumentController::class, 'downloadTemplate'])->name('documents.template');
    });
});

// Profile Routes (All authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:6,1')->name('password.update');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('error-logs', [ErrorLogController::class, 'index'])->name('error-logs.index');
    Route::get('error-logs/{errorId}', [ErrorLogController::class, 'show'])->name('error-logs.show');
    Route::get('error-logs-statistics', [ErrorLogController::class, 'statistics'])->name('error-logs.statistics');
    
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('activity-logs/{id}', [ActivityLogController::class, 'show'])->name('activity-logs.show');

    // Google Drive One-Door Integration Settings
    Route::get('gdrive', [GoogleDriveSettingController::class, 'index'])->name('gdrive.index');
    Route::get('gdrive/connect', [GoogleDriveSettingController::class, 'connect'])->name('gdrive.connect');
    Route::get('gdrive/callback', [GoogleDriveSettingController::class, 'callback'])->name('gdrive.callback');
    Route::post('gdrive/settings', [GoogleDriveSettingController::class, 'updateSettings'])->name('gdrive.settings');
    Route::post('gdrive/create-root-folder', [GoogleDriveSettingController::class, 'createRootFolder'])->name('gdrive.create-root-folder');
    Route::post('gdrive/test', [GoogleDriveSettingController::class, 'testConnection'])->name('gdrive.test');
    Route::post('gdrive/disconnect', [GoogleDriveSettingController::class, 'disconnect'])->name('gdrive.disconnect');
});
