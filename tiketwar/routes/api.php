<?php

use App\Http\Controllers\Api\KonserController;
use App\Http\Controllers\Api\PesananController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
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