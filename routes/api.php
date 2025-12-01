<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobApiController;
use App\Http\Controllers\Api\ApplicationApiController;

Route::get('/status', fn () => ['status' => 'API is running :)']);

Route::get('/public/jobs', [JobApiController::class, 'publicIndex']);

// auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// semua route di bawah ini butuh token Sanctum
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // JOBS (admin & public list)
    Route::get('/jobs',         [JobApiController::class, 'index']);
    Route::get('/jobs/{job}',   [JobApiController::class, 'show']);
    Route::post('/jobs',        [JobApiController::class, 'store']);   // admin only
    Route::put('/jobs/{job}',   [JobApiController::class, 'update']);  // admin only
    Route::delete('/jobs/{job}',[JobApiController::class, 'destroy']); // admin only

    // APPLICATIONS (apply via API)
    Route::get('/applications',           [ApplicationApiController::class, 'index']); // admin
    Route::post('/jobs/{job}/apply',      [ApplicationApiController::class, 'store']); // jobseeker

    Route::patch('/applications/{application}/status', [ApplicationApiController::class, 'updateStatus']);
});