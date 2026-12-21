<?php

use App\Http\Controllers\AiPunditController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\DokpusController;
use App\Http\Controllers\KmbArchiveController;
use App\Http\Controllers\LiveChatController;
use App\Http\Controllers\NewsArchiveController;
use App\Http\Controllers\ProgramEccController;
use App\Http\Controllers\PromoArchiveController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Fallback penyajian file storage publik untuk hosting cPanel (tanpa wajib symlink public/storage)
Route::get('/storage/{path}', function (string $path) {
    $normalized = ltrim(str_replace('\\', '/', $path), '/');

    if ($normalized === '' || str_contains($normalized, '..')) {
        abort(404);
    }

    $disk = Storage::disk('public');
    if (! $disk->exists($normalized)) {
        abort(404);
    }

    $baseDir = realpath($disk->path(''));
    $fullPath = realpath($disk->path($normalized));

    if (! $baseDir || ! $fullPath || ! str_starts_with($fullPath, $baseDir)) {
        abort(404);
    }

    return $disk->response($normalized, null, [
        'Cache-Control' => 'public, max-age=86400',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->where('path', '.*')->name('storage.public');

Route::get('/', [DokpusController::class, 'index'])->name('dokpus.index');

Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Bidang Program & Siaran TVRI Maluku - Executive Command Center (ECC)
Route::get('/program', [ProgramEccController::class, 'index'])->name('program.index');
Route::post('/program/auth/login', [ProgramEccController::class, 'login'])->name('program.auth.login');
Route::post('/program/auth/logout', [ProgramEccController::class, 'logout'])->name('program.auth.logout');
Route::middleware('auth')->get('/program/report/pdf', [ProgramEccController::class, 'exportPdfReport'])->name('program.report.pdf');

// Unit Kerja Berita TVRI Maluku - Newsroom Digital Archive Management System
Route::get('/berita', [NewsArchiveController::class, 'index'])->name('berita.index');
Route::post('/berita/auth/login', [NewsArchiveController::class, 'login'])->name('berita.auth.login');
Route::post('/berita/auth/logout', [NewsArchiveController::class, 'logout'])->name('berita.auth.logout');
Route::middleware('auth')->get('/berita/report/pdf', [NewsArchiveController::class, 'exportPdfReport'])->name('berita.report.pdf');
Route::middleware('auth')->get('/berita/backup/export', [NewsArchiveController::class, 'exportBackup'])->name('berita.backup.export');

// Bidang Unit Kerja KMB TVRI Maluku - KMB Digital Audio Visual Archive Management System
Route::get('/kmb', [KmbArchiveController::class, 'index'])->name('kmb.index');
Route::post('/kmb/auth/login', [KmbArchiveController::class, 'login'])->name('kmb.auth.login');
Route::post('/kmb/auth/logout', [KmbArchiveController::class, 'logout'])->name('kmb.auth.logout');
Route::middleware('auth')->get('/kmb/report/pdf', [KmbArchiveController::class, 'exportPdfReport'])->name('kmb.report.pdf');
Route::middleware('auth')->get('/kmb/backup/export', [KmbArchiveController::class, 'exportBackup'])->name('kmb.backup.export');

// Bidang Promo TVRI Maluku - Promo Digital Audio Visual Archive Management System
Route::get('/promo', [PromoArchiveController::class, 'index'])->name('promo.index');
Route::post('/promo/auth/login', [PromoArchiveController::class, 'login'])->name('promo.auth.login');
Route::post('/promo/auth/logout', [PromoArchiveController::class, 'logout'])->name('promo.auth.logout');
Route::middleware('auth')->get('/promo/report/pdf', [PromoArchiveController::class, 'exportPdfReport'])->name('promo.report.pdf');
Route::middleware('auth')->get('/promo/backup/export', [PromoArchiveController::class, 'exportBackup'])->name('promo.backup.export');

Route::middleware('auth')->prefix('api')->name('api.')->group(function () {
    Route::get('/archives', [ArchiveController::class, 'index'])->name('archives.index');
    Route::post('/archives', [ArchiveController::class, 'store'])->name('archives.store');
    Route::post('/archives/{code}', [ArchiveController::class, 'update'])->name('archives.update');
    Route::delete('/archives/{code}', [ArchiveController::class, 'destroy'])->name('archives.destroy');

    Route::post('/bookmarks/{code}/toggle', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');

    Route::get('/live-chats', [LiveChatController::class, 'index'])->name('live-chats.index');
    Route::post('/live-chats', [LiveChatController::class, 'store'])->name('live-chats.store');

    Route::post('/ai-pundit', [AiPunditController::class, 'ask'])->name('ai-pundit.ask');

    // Program ECC API Endpoints
    Route::prefix('program')->name('program.')->group(function () {
        Route::get('/bootstrap', [ProgramEccController::class, 'bootstrap'])->name('bootstrap');
        Route::post('/items', [ProgramEccController::class, 'storeProgram'])->name('items.store');
        Route::post('/items/{program}', [ProgramEccController::class, 'updateProgram'])->name('items.update');
        Route::delete('/items/{program}', [ProgramEccController::class, 'destroyProgram'])->name('items.destroy');

        Route::post('/schedules', [ProgramEccController::class, 'storeSchedule'])->name('schedules.store');
        Route::post('/schedules/{schedule}', [ProgramEccController::class, 'updateSchedule'])->name('schedules.update');
        Route::delete('/schedules/{schedule}', [ProgramEccController::class, 'destroySchedule'])->name('schedules.destroy');

        Route::post('/evaluations', [ProgramEccController::class, 'storeEvaluation'])->name('evaluations.store');
        Route::delete('/evaluations/{evaluation}', [ProgramEccController::class, 'destroyEvaluation'])->name('evaluations.destroy');

        Route::post('/documents', [ProgramEccController::class, 'storeDocument'])->name('documents.store');
        Route::post('/documents/{document}', [ProgramEccController::class, 'updateDocument'])->name('documents.update');
        Route::delete('/documents/{document}', [ProgramEccController::class, 'destroyDocument'])->name('documents.destroy');
        Route::post('/documents/{document}/verify', [ProgramEccController::class, 'verifyDocumentIntegrity'])->name('documents.verify');

        Route::post('/package-names', [ProgramEccController::class, 'storePackageName'])->name('package-names.store');
        Route::delete('/package-names/{packageName}', [ProgramEccController::class, 'destroyPackageName'])->name('package-names.destroy');

        Route::post('/packages', [ProgramEccController::class, 'storePackage'])->name('packages.store');
        Route::post('/packages/{package}', [ProgramEccController::class, 'updatePackage'])->name('packages.update');
        Route::post('/packages/{package}/verify', [ProgramEccController::class, 'verifyPackageIntegrity'])->name('packages.verify');
        Route::delete('/packages/{package}', [ProgramEccController::class, 'destroyPackage'])->name('packages.destroy');
    });

    // Newsroom Digital Archive API Endpoints (Unit Kerja Berita)
    Route::prefix('berita')->name('berita.')->group(function () {
        Route::get('/bootstrap', [NewsArchiveController::class, 'bootstrap'])->name('bootstrap');
        Route::get('/media/{newsArchive}', [NewsArchiveController::class, 'streamPrivateMedia'])->name('media');

        Route::post('/archives', [NewsArchiveController::class, 'storeArchive'])->name('archives.store');
        Route::post('/archives/{newsArchive}', [NewsArchiveController::class, 'updateArchive'])->name('archives.update');
        Route::post('/archives/{newsArchive}/verify', [NewsArchiveController::class, 'verifyArchiveIntegrity'])->name('archives.verify');
        Route::delete('/archives/{newsArchive}', [NewsArchiveController::class, 'destroyArchive'])->name('archives.destroy');

        Route::post('/categories', [NewsArchiveController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{newsCategory}', [NewsArchiveController::class, 'destroyCategory'])->name('categories.destroy');

        Route::post('/folders', [NewsArchiveController::class, 'storeFolder'])->name('folders.store');

        Route::post('/loans', [NewsArchiveController::class, 'storeLoan'])->name('loans.store');
        Route::post('/loans/{newsLoan}/return', [NewsArchiveController::class, 'returnLoan'])->name('loans.return');

        Route::post('/users', [NewsArchiveController::class, 'storeUser'])->name('users.store');
        Route::post('/users/{user}', [NewsArchiveController::class, 'updateUserRole'])->name('users.update');
    });

    // KMB Digital Archive API Endpoints (Bidang Unit Kerja KMB)
    Route::prefix('kmb')->name('kmb.')->group(function () {
        Route::get('/bootstrap', [KmbArchiveController::class, 'bootstrap'])->name('bootstrap');
        Route::get('/media/{kmbArchive}', [KmbArchiveController::class, 'streamPrivateMedia'])->name('media');

        Route::post('/archives', [KmbArchiveController::class, 'storeArchive'])->name('archives.store');
        Route::post('/archives/{kmbArchive}', [KmbArchiveController::class, 'updateArchive'])->name('archives.update');
        Route::post('/archives/{kmbArchive}/verify', [KmbArchiveController::class, 'verifyArchiveIntegrity'])->name('archives.verify');
        Route::delete('/archives/{kmbArchive}', [KmbArchiveController::class, 'destroyArchive'])->name('archives.destroy');

        Route::post('/categories', [KmbArchiveController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{kmbCategory}', [KmbArchiveController::class, 'destroyCategory'])->name('categories.destroy');

        Route::post('/folders', [KmbArchiveController::class, 'storeFolder'])->name('folders.store');

        Route::post('/loans', [KmbArchiveController::class, 'storeLoan'])->name('loans.store');
        Route::post('/loans/{kmbLoan}/return', [KmbArchiveController::class, 'returnLoan'])->name('loans.return');

        Route::post('/users', [KmbArchiveController::class, 'storeUser'])->name('users.store');
    });

    // Promo Digital Archive API Endpoints (Bidang Promo)
    Route::prefix('promo')->name('promo.')->group(function () {
        Route::get('/bootstrap', [PromoArchiveController::class, 'bootstrap'])->name('bootstrap');
        Route::get('/media/{promoArchive}', [PromoArchiveController::class, 'streamPrivateMedia'])->name('media');

        Route::post('/archives', [PromoArchiveController::class, 'storeArchive'])->name('archives.store');
        Route::post('/archives/{promoArchive}', [PromoArchiveController::class, 'updateArchive'])->name('archives.update');
        Route::post('/archives/{promoArchive}/verify', [PromoArchiveController::class, 'verifyArchiveIntegrity'])->name('archives.verify');
        Route::delete('/archives/{promoArchive}', [PromoArchiveController::class, 'destroyArchive'])->name('archives.destroy');

        Route::post('/categories', [PromoArchiveController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{promoCategory}', [PromoArchiveController::class, 'destroyCategory'])->name('categories.destroy');

        Route::post('/folders', [PromoArchiveController::class, 'storeFolder'])->name('folders.store');

        Route::post('/loans', [PromoArchiveController::class, 'storeLoan'])->name('loans.store');
        Route::post('/loans/{promoLoan}/return', [PromoArchiveController::class, 'returnLoan'])->name('loans.return');

        Route::post('/users', [PromoArchiveController::class, 'storeUser'])->name('users.store');
    });
});
