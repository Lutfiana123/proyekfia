<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KerusakanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\GangguanController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\LaporanPeminjamanController;
use App\Http\Controllers\LaporanGangguanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\JenisBarangController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\UnitKerjaController;

/*
|--------------------------------------------------------------------------
| Web Routes - SIPPTI+ (Sistem Informasi Peminjaman & Perbaikan TI)
|--------------------------------------------------------------------------
*/

// ================= 1. ROOT & AUTH ROUTES =================
Route::get('/', function () {
    return session('is_logged_in', false) ?
        (session('level') === 'admin' ? redirect()->route('admin.dashboard') : redirect()->route('home'))
        : redirect()->route('login');
})->name('root');

// Guest Routes
Route::middleware(['session.guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
    Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('forgot.password');
    Route::post('/forgot-password', [LoginController::class, 'sendResetLink'])->name('forgot.password.send');
});

// ================= 2. AUTHENTICATED ROUTES =================
Route::middleware(['session.auth'])->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /**
     * ========================================
     * DASHBOARD & PROFILE
     * ========================================
     */
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard/stats', [HomeController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/api/dashboard/chart-data', [HomeController::class, 'getChartData'])->name('dashboard.chart.data');

    // Profile Management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    });
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    // Settings & Help
    Route::get('/pengaturan', function () {
        return view('pengaturan');
    })->name('pengaturan');

    Route::get('/bantuan', function () {
        return view('bantuan');
    })->name('bantuan');

    Route::get('/panduan', function () {
        return view('panduan');
    })->name('panduan');

    /**
     * ========================================
     * ✅ MODUL PEMINJAMAN (2-LEVEL SIMPLIFIED)
     * ========================================
     */
    Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
        // Main CRUD Routes
        Route::get('/', [PeminjamanController::class, 'index'])->name('index');
        Route::get('/create', [PeminjamanController::class, 'create'])->name('create');
        Route::post('/', [PeminjamanController::class, 'store'])->name('store');
        Route::get('/{id}', [PeminjamanController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PeminjamanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PeminjamanController::class, 'update'])->name('update');
        Route::delete('/{id}', [PeminjamanController::class, 'destroy'])->name('destroy');

        // Additional Actions
        Route::post('/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('kembalikan');
        Route::post('/{id}/perpanjang', [PeminjamanController::class, 'perpanjang'])->name('perpanjang');
        Route::post('/{id}/update-status', [PeminjamanController::class, 'updateStatus'])->name('update-status');

        // ✅ FIXED: API route untuk AJAX dropdown - menggunakan query string
        Route::get('/api/barang-by-jenis', [PeminjamanController::class, 'getBarangByJenis'])
            ->name('api.barang-by-jenis');

        // API untuk jenis barang
        Route::get('/api/jenis-barang', [PeminjamanController::class, 'getJenisBarang'])
            ->name('api.jenis-barang');

        // API untuk barang tersedia
        Route::get('/api/barang-tersedia', [PeminjamanController::class, 'getBarangTersedia'])
            ->name('api.barang-tersedia');

        // Reports & Export
        Route::get('/{id}/report', [PeminjamanController::class, 'report'])->name('report');
        Route::get('/{id}/unduh', [PeminjamanController::class, 'unduh'])->name('unduh');
        Route::get('/{id}/cetak', [PeminjamanController::class, 'cetak'])->name('cetak');
        Route::get('/export/excel', [PeminjamanController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [PeminjamanController::class, 'exportPdf'])->name('export.pdf');

        // Calendar View
        Route::get('/kalender', [PeminjamanController::class, 'kalender'])->name('kalender');
        Route::get('/api/kalender/events', [PeminjamanController::class, 'getKalenderEvents'])->name('api.kalender.events');
    });

    /**
     * ========================================
     * ✅ MODUL KERUSAKAN (3-LEVEL) - FIXED & COMPLETE
     * ========================================
     */
    Route::prefix('kerusakan')->name('kerusakan.')->group(function () {
        // Main CRUD Routes
        Route::get('/', [KerusakanController::class, 'index'])->name('index');
        Route::get('/create', [KerusakanController::class, 'create'])->name('create');
        Route::post('/', [KerusakanController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [KerusakanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [KerusakanController::class, 'update'])->name('update');
        Route::delete('/{id}', [KerusakanController::class, 'destroy'])->name('destroy');

        // Reports & Export
        Route::get('/{id}/report', [KerusakanController::class, 'report'])->name('report');
        Route::get('/{id}/unduh', [KerusakanController::class, 'unduh'])->name('unduh');
        Route::get('/{id}/cetak', [KerusakanController::class, 'cetak'])->name('cetak');
        Route::get('/export/excel', [KerusakanController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [KerusakanController::class, 'exportPdf'])->name('export.pdf');

        // Status Management
        Route::post('/{id}/update-status', [KerusakanController::class, 'updateStatus'])->name('update-status');
        Route::post('/{id}/assign-technician', [KerusakanController::class, 'assignTechnician'])->name('assign-technician');
        Route::post('/{id}/complete', [KerusakanController::class, 'complete'])->name('complete');

        // ✅ API ROUTES - HARUS DI ATAS ROUTE {id}
        // API 1: Get Jenis Barang by Ruangan (dari id_jenis di tabel barang)
        Route::get('/api/jenis-by-ruangan/{ruangan}', [KerusakanController::class, 'getJenisBarangByRuangan'])
            ->name('jenis-by-ruangan');

        // API 2: Get Barang by Ruangan + Jenis
        Route::get('/api/barang-by-ruangan-jenis', [KerusakanController::class, 'getBarangByRuanganDanJenis'])
            ->name('barang-by-ruangan-jenis');

        // API untuk dashboard
        Route::get('/api/stats', [KerusakanController::class, 'getStats'])->name('api.stats');
        Route::get('/api/chart-data', [KerusakanController::class, 'getChartData'])->name('api.chart-data');

        // Show Route - HARUS PALING BAWAH
        Route::get('/{id}', [KerusakanController::class, 'show'])->name('show');
    });

    /**
     * ========================================
     * MODUL GANGGUAN
     * ========================================
     */
    Route::prefix('gangguan')->name('gangguan.')->group(function () {
        // Main CRUD Routes
        Route::get('/', [GangguanController::class, 'index'])->name('index');
        Route::get('/create', [GangguanController::class, 'create'])->name('create');
        Route::post('/', [GangguanController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [GangguanController::class, 'edit'])->name('edit');
        Route::put('/{id}', [GangguanController::class, 'update'])->name('update');
        Route::delete('/{id}', [GangguanController::class, 'destroy'])->name('destroy');

        // ✅ API ROUTES - HARUS DI ATAS ROUTE {id}
        // API 1: Get Jenis Barang by Ruangan (dari id_jenis di tabel barang)
        Route::get('/jenis-by-ruangan/{ruangan}', [GangguanController::class, 'getJenisByRuangan'])
            ->name('jenis-by-ruangan');

        // API 2: Get Barang by Ruangan + Jenis
        Route::get('/barang-by-ruangan-jenis', [GangguanController::class, 'getBarangByRuanganJenis'])
            ->name('barang-by-ruangan-jenis');

        // Reports & Export
        Route::get('/{id}/report', [GangguanController::class, 'report'])->name('report');
        Route::get('/{id}/unduh', [GangguanController::class, 'unduh'])->name('unduh');
        Route::get('/{id}/cetak', [GangguanController::class, 'cetak'])->name('cetak');
        Route::get('/export/excel', [GangguanController::class, 'exportExcel'])->name('export.excel');

        // Status Management
        Route::post('/{id}/update-status', [GangguanController::class, 'updateStatus'])->name('update-status');

        // API untuk dashboard
        Route::get('/api/stats', [GangguanController::class, 'getStats'])->name('api.stats');

        // Show Route - HARUS PALING BAWAH
        Route::get('/{id}', [GangguanController::class, 'show'])->name('show');
    });
});

/**
 * ========================================
 * MODUL LAPORAN
 * ========================================
 */
Route::prefix('laporan')->name('laporan.')->group(function () {

    // Dashboard Laporan
    Route::get('/', [LaporanKerusakanController::class, 'dashboard'])->name('dashboard');

    // Laporan Kerusakan
    Route::prefix('kerusakan')->name('kerusakan.')->group(function () {
        Route::get('/', [LaporanKerusakanController::class, 'index'])->name('index');
        Route::get('/export', [LaporanKerusakanController::class, 'exportExcel'])->name('export');
        Route::get('/pdf', [LaporanKerusakanController::class, 'downloadPDF'])->name('pdf');
        Route::get('/cetak', [LaporanKerusakanController::class, 'cetak'])->name('cetak');
        Route::get('/grafik', [LaporanKerusakanController::class, 'grafik'])->name('grafik');
        Route::get('/api/chart-data', [LaporanKerusakanController::class, 'getChartData'])->name('api.chart-data');
    });

    // Laporan Peminjaman
    Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
        Route::get('/', [LaporanPeminjamanController::class, 'index'])->name('index');
        Route::get('/export', [LaporanPeminjamanController::class, 'export'])->name('export');
        Route::get('/pdf', [LaporanPeminjamanController::class, 'pdf'])->name('pdf');
        Route::get('/cetak', [LaporanPeminjamanController::class, 'cetak'])->name('cetak');
        Route::get('/grafik', [LaporanPeminjamanController::class, 'grafik'])->name('grafik');
        Route::get('/api/chart-data', [LaporanPeminjamanController::class, 'getChartData'])->name('api.chart-data');
    });

    // Laporan Gangguan
    Route::prefix('gangguan')->name('gangguan.')->group(function () {
        Route::get('/', [LaporanGangguanController::class, 'index'])->name('index');
        Route::get('/export', [LaporanGangguanController::class, 'exportExcel'])->name('export');
        Route::get('/pdf', [LaporanGangguanController::class, 'downloadPDF'])->name('pdf');
        Route::get('/cetak', [LaporanGangguanController::class, 'cetak'])->name('cetak');
        Route::get('/grafik', [LaporanGangguanController::class, 'grafik'])->name('grafik');
        Route::get('/dashboard-stats', [LaporanGangguanController::class, 'getDashboardStats'])->name('dashboard.stats');
        Route::get('/api/chart-data', [LaporanGangguanController::class, 'getChartData'])->name('api.chart-data');
    }); // <- TAMBAHKAN TITIK KOMA DAN TUTUP GROUP DENGAN BENAR
});