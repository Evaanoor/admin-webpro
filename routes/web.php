<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('layanan', LayananController::class)->except(['show']);

    Route::get('/portfolio', [DashboardController::class, 'portfolio'])->name('portfolio');
    Route::get('/portfolio/create', [DashboardController::class, 'portfolioCreate'])->name('portfolio.create');

    Route::get('/harga', [DashboardController::class, 'harga'])->name('harga');
    Route::get('/testimoni', [DashboardController::class, 'testimoni'])->name('testimoni');
    Route::get('/pesan', [DashboardController::class, 'pesan'])->name('pesan');
    Route::get('/pengaturan', [DashboardController::class, 'pengaturan'])->name('pengaturan');
    Route::post('/pengaturan', [DashboardController::class, 'updateSettings'])->name('pengaturan.update');
});
