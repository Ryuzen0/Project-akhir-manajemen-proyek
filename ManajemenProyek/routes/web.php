<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\DonasiAdminController;
use App\Http\Controllers\Auth\LoginController;

// ══════════════════════════════════════════
//  HALAMAN PUBLIK
// ══════════════════════════════════════════
Route::get('/',         [WelcomeController::class, 'index'])->name('welcome');
Route::get('/kegiatan', [PageController::class, 'kegiatan'])->name('kegiatan');

// Detail kegiatan publik ── BARU
Route::get('/kegiatan/{kegiatan}', [KegiatanController::class, 'show'])->name('kegiatan.show');

Route::get('/tentang',  [PageController::class, 'tentang'])->name('tentang');
Route::get('/donasi',   [PageController::class, 'donasi'])->name('donasi');
Route::post('/donasi',  [PageController::class, 'donasiStore'])->name('donasi.store');
Route::get('/donasi/status', [PageController::class, 'donasiStatus'])->name('donasi.status');
Route::get('/donasi/laporan', [PageController::class, 'donasiReport'])->name('donasi.report');

// Live JSON endpoint untuk donasi (opsional, untuk realtime)
Route::get('/donasi/live', [PageController::class, 'donasiLive'])->name('donasi.live');

Route::get('/kontak',   [PageController::class, 'contact'])->name('contact');
Route::post('/kontak',  [PageController::class, 'contactSend'])->name('contact.send');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');
Route::get('/jadwal-rutin', [PageController::class, 'jadwalRutin'])->name('jadwal.rutin');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// ══════════════════════════════════════════
//  AUTH
// ══════════════════════════════════════════
Route::get('/login',   [LoginController::class, 'showLogin'])->name('login');
Route::post('/login',  [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ══════════════════════════════════════════
//  PANEL ADMIN
// ══════════════════════════════════════════
Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',          fn() => redirect()->route('admin.kegiatan.index'));
    // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route::get('/kalender',  [KalenderController::class,  'index'])->name('kalender');

    // Kegiatan CRUD + hapus foto
    Route::resource('kegiatan', KegiatanController::class)->except(['show', 'create']);
    Route::delete('/kegiatan/foto/{foto}', [KegiatanController::class, 'destroyFoto'])->name('kegiatan.foto.destroy');

    // Donasi admin
    Route::get('/donasi',                               [DonasiAdminController::class, 'index'])->name('donasi.index');
    Route::put('/donasi/{program}',                     [DonasiAdminController::class, 'update'])->name('donasi.update');
    Route::patch('/donasi/{program}/toggle',            [DonasiAdminController::class, 'toggleActive'])->name('donasi.toggle');
    Route::patch('/donasi/tx/{transaction}/verify',     [DonasiAdminController::class, 'verifyTransaction'])->name('donasi.verify');
    Route::patch('/donasi/tx/{transaction}/reject',     [DonasiAdminController::class, 'rejectTransaction'])->name('donasi.reject');

    // Pengaturan website
    Route::get('/pengaturan', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::patch('/pengaturan', [AdminSettingsController::class, 'update'])->name('settings.update');
});
