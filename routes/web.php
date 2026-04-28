<?php

use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\UnitKerjaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 🌐 PUBLIC (FORM PRESENSI)
|--------------------------------------------------------------------------
*/
Route::get('/', [KehadiranController::class, 'index'])->name('kehadiran.index');
Route::post('/kirim-kehadiran', [KehadiranController::class, 'store'])->name('kehadiran.store');
Route::get('/pegawai-by-nip', [KehadiranController::class, 'getByNip']);

/*
|--------------------------------------------------------------------------
| 🔐 AUTH (SEMUA ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | 👤 PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    

    /*
    |--------------------------------------------------------------------------
    | 📊 KEHADIRAN ADMIN
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {

        Route::get('/pegawai-data', [PegawaiController::class, 'data'])
            ->name('pegawai.data');

        Route::get('/unit-data', [UnitKerjaController::class, 'data'])
            ->name('unit.data');

        Route::get('/lokasi-data', [LokasiController::class, 'data'])
            ->name('lokasi.data');
        Route::get('/kehadiran-data', [KehadiranController::class, 'data'])
            ->name('kehadiran.data');
        
        Route::get('/laporan-data', [KehadiranController::class, 'laporanData'])
            ->name('laporan.data');

        Route::get('/laporan', function () {
            return view('admin.laporan.index');
        })->name('admin.laporan.index');

        // LIST + DETAIL
        Route::get('/kehadiran', [KehadiranController::class, 'adminIndex'])
            ->name('admin.kehadiran.index');

        Route::get('/kehadiran/{tanggal}', [KehadiranController::class, 'show'])
            ->name('admin.kehadiran.show');

        // EDIT + DELETE
        Route::get('/kehadiran/{id}/edit', [KehadiranController::class, 'edit'])
            ->name('admin.kehadiran.edit');

        Route::delete('/kehadiran/{id}', [KehadiranController::class, 'destroy'])
            ->name('admin.kehadiran.destroy');

        // EXPORT
        Route::get('/kehadiran/{tanggal}/excel', [KehadiranController::class, 'exportExcel'])
            ->name('admin.kehadiran.excel');


        /*
        |--------------------------------------------------------------------------
        | 📍 MASTER LOKASI
        |--------------------------------------------------------------------------
        */
        Route::resource('lokasi', LokasiController::class);


        /*
        |--------------------------------------------------------------------------
        | 👥 MASTER PEGAWAI
        |--------------------------------------------------------------------------
        */
        Route::resource('pegawai', PegawaiController::class);

        /*
        |--------------------------------------------------------------------------
        | 👥 MASTER Unit Kerja
        |--------------------------------------------------------------------------
        */
        Route::resource('unit', UnitKerjaController::class);


        

    });

});

require __DIR__.'/auth.php';