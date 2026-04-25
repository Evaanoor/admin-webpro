<?php

use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\HargaController;
use App\Http\Controllers\Api\KontakController;
use App\Http\Controllers\Api\LayananController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\TestimoniController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — /api/...
|--------------------------------------------------------------------------
*/

// Dashboard ringkasan
Route::get('/dashboard', [DashboardApiController::class, 'index']);

// 1. Layanan — GET, POST, PUT, DELETE
Route::apiResource('layanan', LayananController::class);

// 2. Portofolio — GET, POST, PUT, DELETE
Route::get('/portofolio/kategori', [PortfolioController::class, 'kategori']);
Route::apiResource('portofolio', PortfolioController::class);

// 3. Harga — GET, POST, PUT, DELETE
Route::apiResource('harga', HargaController::class);

// 4. Testimoni — GET, POST, PUT, DELETE
Route::apiResource('testimoni', TestimoniController::class);

// 5. Kontak/Pesan — POST (user), GET (admin)
Route::get('/kontak/statistik', [KontakController::class, 'statistik']);
Route::patch('/kontak/{id}/status', [KontakController::class, 'updateStatus']);
Route::apiResource('kontak', KontakController::class)->except(['update']);

// 6. Pengaturan Umum
Route::get('/settings', [SettingController::class, 'index']);
Route::put('/settings', [SettingController::class, 'bulkUpdate']);
Route::get('/settings/{key}', [SettingController::class, 'show']);
Route::put('/settings/{key}', [SettingController::class, 'update']);
