<?php

use App\Http\Controllers\Api\KonserController;
use App\Http\Controllers\Api\PesananController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LaporanController as ApiLaporanController;
use App\Http\Controllers\Api\TokenController; // BARU


// Token admin (Tugas Rumah: Sanctum dan Audit Keamanan) // BARU
Route::post('/login', [TokenController::class, 'store'])
 ->middleware('throttle:login')->name('api.login');

Route::middleware('auth:sanctum')->group(function () { // BARU
    Route::post('/logout', [TokenController::class, 'destroy']) // BARU
    ->name('api.logout'); // BARU

    Route::get('/admin/pesanan', [PesananController::class, 'index'])
        ->middleware('abilities:pesanan:baca')
        ->name('api.admin.pesanan.index');

    Route::post('/konser', [KonserController::class, 'store'])
        ->name('api.konser.store');

    Route::put('/konser/{konser}', [KonserController::class, 'update'])
        ->whereNumber('konser')
        ->name('api.konser.update');

    Route::delete('/konser/{konser}', [KonserController::class, 'destroy'])
        ->whereNumber('konser')
        ->name('api.konser.destroy');

    Route::patch('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])
        ->whereNumber('pesanan')
        ->name('api.pesanan.bayar');

    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])
        ->whereNumber('pesanan')
        ->name('api.pesanan.batal');

    Route::get('/admin/laporan', [ApiLaporanController::class, 'index'])
        ->name('api.admin.laporan.index');

});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API publik TiketWar (modul API dan Autentikasi, kelas) // BARU
Route::get('/konser', [KonserController::class, 'index']) // BARU
 ->name('api.konser.index'); // BARU

Route::get('/konser/{konser}', [KonserController::class, 'show']) // BARU
 ->whereNumber('konser')->name('api.konser.show');

Route::post('/konser/{konser}/pesanan', [PesananController::class, 'store']) // BARU
 ->whereNumber('konser')->name('api.pesanan.store');

 

