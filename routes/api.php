<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MotorcycleController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminMotorcycleController;
use App\Http\Controllers\AdminBrandController;
use App\Http\Controllers\AdminNewsController;

// Ganti file: routes/api.php

// ─── Public Routes ────────────────────────────────────────────

Route::get('/home', [HomeController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::get('/motorcycles',       [MotorcycleController::class, 'index']);
Route::get('/motorcycles/types', [MotorcycleController::class, 'types']);
Route::get('/motorcycles/{id}',  [MotorcycleController::class, 'show']);

Route::get('/news',      [NewsController::class, 'index']);
Route::get('/news/{id}', [NewsController::class, 'show']);

Route::post('/contact', [ContactController::class, 'store']);

// ─── Protected: semua user yang sudah login ───────────────────
Route::middleware(['auth:sanctum', 'is_active'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // ─── Admin only ───────────────────────────────────────────
    Route::middleware('admin')->prefix('admin')->group(function () {

        // Motor
        Route::get('/motorcycles',         [AdminMotorcycleController::class, 'index']);
        Route::post('/motorcycles',        [AdminMotorcycleController::class, 'store']);
        Route::get('/motorcycles/{id}',    [AdminMotorcycleController::class, 'show']);
        Route::put('/motorcycles/{id}',    [AdminMotorcycleController::class, 'update']);
        Route::delete('/motorcycles/{id}', [AdminMotorcycleController::class, 'destroy']);

        // Brand
        Route::get('/brands',         [AdminBrandController::class, 'index']);
        Route::post('/brands',        [AdminBrandController::class, 'store']);
        Route::put('/brands/{id}',    [AdminBrandController::class, 'update']);
        Route::delete('/brands/{id}', [AdminBrandController::class, 'destroy']);

        // Berita
        Route::get('/news',         [AdminNewsController::class, 'index']);
        Route::post('/news',        [AdminNewsController::class, 'store']);
        Route::get('/news/{id}',    [AdminNewsController::class, 'show']);
        Route::put('/news/{id}',    [AdminNewsController::class, 'update']);
        Route::delete('/news/{id}', [AdminNewsController::class, 'destroy']);
    });
});
