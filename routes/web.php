<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/permintaan');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::controller(PermintaanController::class)->group(function () {
        Route::get('/permintaan', 'index')->name('permintaan.index');
        Route::get('/permintaan/create', 'create')->name('permintaan.create');
        Route::post('/permintaan', 'store')->name('permintaan.store');
        Route::get('/permintaan/{permintaan}', 'show')->name('permintaan.show');
        Route::delete('/permintaan/{permintaan}', 'destroy')->name('permintaan.destroy');
        Route::patch('/permintaan/{permintaan}/putusan', 'putusan')->name('permintaan.putusan');
    });
});
