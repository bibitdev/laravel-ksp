<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\JaminanController;
use App\Http\Controllers\KategoriDokumenController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpananController;
use Illuminate\Support\Facades\Route;

// ─── Halaman Publik ────────────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Route Admin + Ketua (sudah login) ────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard — admin dan ketua bisa akses
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,ketua')
        ->name('dashboard');

    // Profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ─── Laporan — admin dan ketua bisa lihat ─────────────────────────────────
    Route::middleware('role:admin,ketua')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/anggota', [LaporanController::class, 'anggota'])->name('laporan.anggota');
        Route::get('/laporan/dokumen', [LaporanController::class, 'dokumen'])->name('laporan.dokumen');
        Route::get('/laporan/simpanan', [LaporanController::class, 'simpanan'])->name('laporan.simpanan');
        Route::get('/laporan/pinjaman', [LaporanController::class, 'pinjaman'])->name('laporan.pinjaman');
    });

    // ─── Modul KSP — hanya admin ──────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {

        // Anggota
        Route::resource('anggota', AnggotaController::class)
            ->parameters(['anggota' => 'anggota']);

        // Kategori Dokumen
        Route::resource('kategori-dokumen', KategoriDokumenController::class)
            ->except(['show'])
            ->parameters(['kategori-dokumen' => 'kategoriDokumen']);

        // Dokumen (termasuk pencarian, unduh & preview)
        Route::resource('dokumen', DokumenController::class)
            ->parameters(['dokumen' => 'dokumen']);
        Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])
            ->name('dokumen.download');
        Route::get('/dokumen/{dokumen}/preview', [DokumenController::class, 'preview'])
            ->name('dokumen.preview');

        // Simpanan
        Route::resource('simpanan', SimpananController::class);

        // Pinjaman
        Route::resource('pinjaman', PinjamanController::class);
        Route::patch('pinjaman/{pinjaman}/status', [PinjamanController::class, 'updateStatus'])
            ->name('pinjaman.updateStatus');

        // Jaminan
        Route::resource('jaminan', JaminanController::class);

        // Angsuran
        Route::resource('angsuran', AngsuranController::class)
            ->except(['edit', 'update', 'destroy']);
    });
});

require __DIR__ . '/auth.php';
