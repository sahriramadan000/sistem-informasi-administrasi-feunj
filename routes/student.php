<?php

use App\Http\Controllers\StudentPortal\StudentAuthController;
use App\Http\Controllers\StudentPortal\StudentOnboardingController;
use App\Http\Controllers\StudentPortal\StudentPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Student Portal Routes (Pemberkasan Wisuda & Pengambilan Ijazah)
|--------------------------------------------------------------------------
| Didaftarkan otomatis pada domain terpisah (STUDENT_DOMAIN) saat produksi,
| atau prefix /portal-wisuda saat development lokal.
*/

Route::middleware(['guest:student', 'throttle:student-portal'])->group(function () {
    Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [StudentAuthController::class, 'login'])
        ->middleware('throttle:student-login')
        ->name('login.submit');
});

Route::middleware(['auth:student', 'student.active', 'throttle:student-portal'])->group(function () {
    Route::get('/lengkapi-profil', [StudentOnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/lengkapi-profil', [StudentOnboardingController::class, 'store'])
        ->middleware('throttle:student-account')
        ->name('onboarding.store');
    Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth:student', 'student.active', 'student.profile', 'throttle:student-portal'])->group(function () {
    Route::get('/', [StudentPortalController::class, 'dashboard'])->name('dashboard');

    // Halaman Terpisah: Pemberkasan Wisuda vs Pengambilan Ijazah
    Route::get('/wisuda', [StudentPortalController::class, 'wisuda'])->name('wisuda');
    Route::get('/ijazah', [StudentPortalController::class, 'ijazah'])->name('ijazah');
    Route::get('/ijazah/tanda-terima', [StudentPortalController::class, 'ijazahReceipt'])
        ->middleware('throttle:student-download')
        ->name('ijazah.receipt');

    // Upload / Re-upload & Preview Berkas Mahasiswa
    Route::post('/documents/{document}/upload', [StudentPortalController::class, 'uploadSubmission'])
        ->middleware('throttle:student-upload')
        ->name('documents.upload');
    Route::get('/submissions/{submission}/preview', [StudentPortalController::class, 'previewSubmission'])
        ->middleware('throttle:student-download')
        ->name('submissions.preview');

    // Pusat Unduhan Template Dokumen (sumber tunggal dari Master Jenis Dokumen)
    Route::get('/templates', [StudentPortalController::class, 'templates'])->name('templates');
    Route::get('/documents/{document}/template/preview', [StudentPortalController::class, 'previewDocumentTemplate'])
        ->middleware('throttle:student-download')
        ->name('documents.template.preview');
    Route::get('/documents/{document}/template', [StudentPortalController::class, 'downloadDocumentTemplate'])
        ->middleware('throttle:student-download')
        ->name('documents.template');

    // Profil & Password
    Route::get('/profil', [StudentPortalController::class, 'profile'])->name('profile');
    Route::put('/profil', [StudentPortalController::class, 'updateProfile'])
        ->middleware('throttle:student-account')
        ->name('profile.update');
    Route::put('/profil/password', [StudentPortalController::class, 'updatePassword'])
        ->middleware('throttle:student-account')
        ->name('profile.password');
});
