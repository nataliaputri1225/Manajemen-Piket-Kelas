<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalpiketController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\HariController;
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('jadwal.index');
    });

    // Publicly accessible for all authenticated users (students and admins)
    Route::get('jadwal', [JadwalpiketController::class, 'index'])->name('jadwal.index');

    // Only accessible by Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('jadwal/create', [JadwalpiketController::class, 'create'])->name('jadwal.create');
        Route::post('jadwal', [JadwalpiketController::class, 'store'])->name('jadwal.store');
        Route::get('jadwal/{jadwal}/edit', [JadwalpiketController::class, 'edit'])->name('jadwal.edit');
        Route::put('jadwal/{jadwal}', [JadwalpiketController::class, 'update'])->name('jadwal.update');
        Route::delete('jadwal/{jadwal}', [JadwalpiketController::class, 'destroy'])->name('jadwal.destroy');

        Route::resource('siswa', SiswaController::class);
        Route::resource('alat', AlatController::class);
        Route::resource('pekerjaan', PekerjaanController::class);
        Route::resource('hari', HariController::class);
    });

    // Move parameterized routes to the bottom to avoid conflicting with static routes like /create
    Route::get('jadwal/{jadwal}', [JadwalpiketController::class, 'show'])->name('jadwal.show');
});