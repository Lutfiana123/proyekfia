<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KerusakanController;
use App\Http\Controllers\GangguanController;

/*
|--------------------------------------------------------------------------
| API Routes (GLOBAL)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


/*
|--------------------------------------------------------------------------
| API PEMINJAMAN
|--------------------------------------------------------------------------
*/
Route::prefix('peminjaman')->name('peminjaman.')->group(function () {

    // Barang berdasarkan jenis (DIPAKAI DROPDOWN)
    Route::get('/barang-by-jenis/{id}', [PeminjamanController::class, 'getBarangByJenis'])
        ->name('barang-by-jenis');

    // Cek ketersediaan barang
    Route::get('/check-availability/{id_barang}', [PeminjamanController::class, 'checkBarangAvailability'])
        ->name('checkAvailability');

    // Statistik dashboard
    Route::get('/dashboard-stats', [PeminjamanController::class, 'getDashboardStats'])
        ->name('dashboard.stats');
});



/*
|--------------------------------------------------------------------------
| API KERUSAKAN
|--------------------------------------------------------------------------
*/
Route::prefix('kerusakan')->name('kerusakan.')->group(function () {

    // Ruangan untuk dropdown
    Route::get('/ruangan', [KerusakanController::class, 'getRuangan'])
        ->name('ruangan');

    // Jenis berdasarkan ruangan
    Route::get('/jenis-by-ruangan/{ruangan}', [KerusakanController::class, 'getJenisBarangByRuangan'])
        ->name('jenis-by-ruangan');

    // Barang berdasarkan ruangan & jenis
    Route::get('/barang-by-ruangan-jenis', [KerusakanController::class, 'getBarangByRuanganDanJenis'])
        ->name('barang-by-ruangan-jenis');

    // Statistik kerusakan
    Route::get('/statistics', [KerusakanController::class, 'getStatistics'])
        ->name('statistics');
});



/*
|--------------------------------------------------------------------------
| API GANGGUAN
|--------------------------------------------------------------------------
*/
Route::prefix('gangguan')->name('gangguan.')->group(function () {

    Route::get('/ruangan', [GangguanController::class, 'getRuangan'])
        ->name('ruangan');

    Route::get('/jenis-by-ruangan/{ruangan}', [GangguanController::class, 'getJenisByRuangan'])
        ->name('jenis-by-ruangan');

    Route::get('/barang-by-ruangan-jenis', [GangguanController::class, 'getBarangByRuanganJenis'])
        ->name('barang-by-ruangan-jenis');

    Route::get('/statistics', [GangguanController::class, 'getStatistics'])
        ->name('statistics');
});
