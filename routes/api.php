<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\SpbuController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/spbu', [SpbuController::class, 'index']);
Route::get('/spbu/{spbu}', [SpbuController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/laporan', [LaporanController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
