<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

Route::get('/', [AppController::class, 'loginView'])->name('login');
Route::post('/login', [AppController::class, 'login']);
Route::post('/logout', [AppController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/karyawan', [AppController::class, 'karyawanDashboard']);
    Route::get('/admin', [AppController::class, 'adminDashboard']);
    
    // Rute Baru Untuk Melengkapi Kekurangan Puncak CRUD Admin
    Route::post('/admin/scan', [AppController::class, 'processScan']);
    Route::post('/admin/karyawan', [AppController::class, 'storeKaryawan']);
    Route::delete('/admin/karyawan/{id}', [AppController::class, 'destroyKaryawan']);
});
