<?php

use App\Http\Controllers\API\V1\AuthenticationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('register', [AuthenticationController::class, 'register'])->name('register');
    Route::post('login', [AuthenticationController::class, 'login'])->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthenticationController::class, 'me'])->name('me');
        Route::post('logout', [AuthenticationController::class, 'logout'])->name('logout');
        Route::patch('profile', [AuthenticationController::class, 'updateProfile'])->name('profile.update');
    });
});
