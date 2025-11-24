<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\Admin\JenisBarangController;
use App\Http\Controllers\Admin\KerusakanController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\GangguanController;
use App\Http\Controllers\Admin\LaporanKerusakanController;
use App\Http\Controllers\Admin\LaporanPeminjamanController;
use App\Http\Controllers\Admin\LaporanGangguanController;

/*
|--------------------------------------------------------------------------
| Admin Routes - SIPPTI+
|--------------------------------------------------------------------------
| Semua route admin otomatis mendapatkan:
| - URL prefix: /admin/...
| - Nama prefix: admin....
*/

Route::middleware(['session.auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /* ===============================
         * DASHBOARD
         * =============================== */
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/statistics', [AdminController::class, 'getStats'])->name('statistics');

        /* ===============================
         * BARANG
         * =============================== */
        Route::prefix('barang')->name('barang.')->group(function () {
            Route::get('/', [BarangController::class, 'index'])->name('index');
            Route::get('/create', [BarangController::class, 'create'])->name('create');
            Route::post('/', [BarangController::class, 'store'])->name('store');
            Route::get('/{id}', [BarangController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [BarangController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BarangController::class, 'update'])->name('update');
            Route::delete('/{id}', [BarangController::class, 'destroy'])->name('destroy');

            // API
            Route::get('/ruangan', [BarangController::class, 'getRuangan'])->name('ruangan');
            Route::get('/by-jenis/{jenisId}', [BarangController::class, 'getBarangByJenis'])->name('byJenis');
            Route::get('/statistics', [BarangController::class, 'getStatistics'])->name('statistics');

            // Export
            Route::get('/export/excel', [BarangController::class, 'exportExcel'])->name('export.excel');
        });

        /* ===============================
         * JENIS BARANG
         * =============================== */
        Route::prefix('jenis-barang')->name('jenis-barang.')->group(function () {
            Route::get('/', [JenisBarangController::class, 'index'])->name('index');
            Route::get('/create', [JenisBarangController::class, 'create'])->name('create');
            Route::post('/', [JenisBarangController::class, 'store'])->name('store');
            Route::get('/{id}', [JenisBarangController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [JenisBarangController::class, 'edit'])->name('edit');
            Route::put('/{id}', [JenisBarangController::class, 'update'])->name('update');
            Route::delete('/{id}', [JenisBarangController::class, 'destroy'])->name('destroy');

            // API
            Route::get('/all', [JenisBarangController::class, 'getAll'])->name('all');
            Route::get('/with-count', [JenisBarangController::class, 'getWithBarangCount'])->name('withCount');
        });

        /* ===============================
         * PEMINJAMAN
         * =============================== */
        Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
            Route::get('/', [PeminjamanController::class, 'index'])->name('index');
            Route::get('/create', [PeminjamanController::class, 'create'])->name('create');
            Route::post('/', [PeminjamanController::class, 'store'])->name('store');
            Route::get('/{id}', [PeminjamanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PeminjamanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PeminjamanController::class, 'update'])->name('update');
            Route::delete('/{id}', [PeminjamanController::class, 'destroy'])->name('destroy');

            // Status
            Route::post('/{id}/update-status', [PeminjamanController::class, 'updateStatus'])->name('update-status');

            // Report
            Route::get('/{id}/report', [PeminjamanController::class, 'report'])->name('report');

            // API
            Route::get('/barang-by-jenis/{id}', [PeminjamanController::class, 'getBarangByJenis'])->name('barang-by-jenis');
        });

        /* ===============================
         * KERUSAKAN
         * =============================== */
        Route::prefix('kerusakan')->name('kerusakan.')->group(function () {
            Route::get('/', [KerusakanController::class, 'index'])->name('index');
            Route::get('/create', [KerusakanController::class, 'create'])->name('create');
            Route::post('/', [KerusakanController::class, 'store'])->name('store');
            Route::get('/{id}', [KerusakanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [KerusakanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [KerusakanController::class, 'update'])->name('update');
            Route::delete('/{id}', [KerusakanController::class, 'destroy'])->name('destroy');

            // API
            Route::get('/jenis-by-ruangan/{ruangan}', [KerusakanController::class, 'getJenisBarangByRuangan'])->name('jenis-by-ruangan');
            Route::get('/barang-by-ruangan-jenis', [KerusakanController::class, 'getBarangByRuanganDanJenis'])->name('barang-by-ruangan-jenis');
        });

        /* ===============================
         * GANGGUAN
         * =============================== */
        Route::prefix('gangguan')->name('gangguan.')->group(function () {
            Route::get('/', [GangguanController::class, 'index'])->name('index');
            Route::get('/create', [GangguanController::class, 'create'])->name('create');
            Route::post('/', [GangguanController::class, 'store'])->name('store');
            Route::get('/{id}', [GangguanController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [GangguanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [GangguanController::class, 'update'])->name('update');
            Route::delete('/{id}', [GangguanController::class, 'destroy'])->name('destroy');

            // Status
            Route::post('/{id}/update-status', [GangguanController::class, 'updateStatus'])->name('update-status');
            Route::post('/{id}/assign', [GangguanController::class, 'assign'])->name('assign');

            // Report
            Route::get('/{id}/report', [GangguanController::class, 'report'])->name('report');

            // API
            Route::get('/api/jenis-by-ruangan/{ruangan}', [GangguanController::class, 'getJenisByRuangan'])->name('api.jenis-by-ruangan');
            Route::get('/api/barang-by-ruangan-jenis', [GangguanController::class, 'getBarangByRuanganJenis'])->name('api.barang-by-ruangan-jenis');
        });

        /* ===============================
         * LAPORAN
         * =============================== */
        Route::prefix('laporan')->name('laporan.')->group(function () {

            // Kerusakan
            Route::prefix('kerusakan')->name('kerusakan.')->group(function () {
                Route::get('/', [LaporanKerusakanController::class, 'index'])->name('index');
                Route::get('/export', [LaporanKerusakanController::class, 'exportExcel'])->name('export');
                Route::get('/pdf', [LaporanKerusakanController::class, 'downloadPDF'])->name('pdf');
            });

            // Peminjaman
            Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
                Route::get('/', [LaporanPeminjamanController::class, 'index'])->name('index');
                Route::get('/export', [LaporanPeminjamanController::class, 'export'])->name('export');
                Route::get('/pdf', [LaporanPeminjamanController::class, 'pdf'])->name('pdf');
            });

            // Gangguan
            Route::prefix('gangguan')->name('gangguan.')->group(function () {
                Route::get('/', [LaporanGangguanController::class, 'index'])->name('index');
                Route::get('/export', [LaporanGangguanController::class, 'exportExcel'])->name('export');
                Route::get('/pdf', [LaporanGangguanController::class, 'downloadPDF'])->name('pdf');
            });
        });

    });

