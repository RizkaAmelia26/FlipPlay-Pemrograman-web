<?php

use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. PUBLIC ROUTES (Bisa diakses tanpa login)
// ==========================================
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{id}', [MediaController::class, 'show']);

// ==========================================
// 2. PROTECTED ROUTES (Wajib Token JWT)
// ==========================================
Route::middleware('auth:api')->group(function () {
    // Endpoint wajib sesuai ketentuan soal (/api/me)
    Route::get('/me', [AuthController::class, 'me']);

    // Auth endpoints yang dilindungi
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // Koleksi pribadi pengguna (Modul 4)
    Route::post('/users/{userId}/koleksi', [MediaController::class, 'tambahKoleksi']);
    Route::delete('/users/{userId}/koleksi/{mediaId}', [MediaController::class, 'hapusKoleksi']);
    Route::get('/users/{userId}/koleksi', [MediaController::class, 'lihatKoleksi']);
    Route::get('/users', function () {
        return \App\Models\User::select('id', 'name', 'email', 'role')->get();
    });

    // ==========================================
    // 3. CREATOR STUDIO (Wajib Token + Role 'creator')
    // ==========================================
    Route::middleware('role:creator')->prefix('creator')->group(function () {
        Route::get('/media', [MediaController::class, 'index']);
        Route::post('/media', [MediaController::class, 'store']);
        Route::get('/media/{id}', [MediaController::class, 'show']);
        Route::match(['put', 'patch'], '/media/{id}', [MediaController::class, 'update']);
        Route::delete('/media/{id}', [MediaController::class, 'destroy']);
    });
});
