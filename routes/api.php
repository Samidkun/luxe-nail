<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\IncomeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua endpoint di sini otomatis prefiks "/api"
*/

// ====== AUTH (Login & Logout) ======
Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum')
    ->name('api.logout');


// ====== RESERVATION API (Protected) ======
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::get('/reservations/{queue_number}', [ReservationController::class, 'show']);
    Route::put('/reservations/{id}', [ReservationController::class, 'update']);
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->get('/user', [ProfileController::class, 'index']);

Route::post('/ai/generate', [AIController::class, 'generate']);
Route::get('/ai-generator', [AIController::class, 'index']);

Route::post('/income/store', [IncomeController::class, 'store']);


