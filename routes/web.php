<?php

use App\Http\Controllers\DokumenDesaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PejabatDesaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [App\Http\Controllers\ProfilController::class, 'welcome']);

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/profil', [App\Http\Controllers\ProfilController::class, 'index']);

Route::get('/berita/{id}', [App\Http\Controllers\BeritaController::class, 'show'])->name('berita.show');


// routes/web.php
use App\Http\Controllers\Admin\DashboardController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

use App\Http\Controllers\Admin\KegiatanController;

Route::prefix('admin')->group(function () {
    Route::resource('kegiatan', KegiatanController::class);
    Route::resource('data_desa', \App\Http\Controllers\Admin\DokumenDesaController::class);
});




