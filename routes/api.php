<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\PasswordResetController;


Route::prefix('v1')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::prefix('auth')->group(function () {
            Route::post('login',  [AuthController::class, 'login']);
            Route::post('password/otp/request', [PasswordResetController::class, 'requestOtp']);
            Route::post('password/otp/resend',  [PasswordResetController::class, 'resendOtp']);
            Route::post('password/otp/verify',  [PasswordResetController::class, 'verifyOtp']);
            Route::post('password/reset',       [PasswordResetController::class, 'resetPassword']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('logout-all', [AuthController::class, 'logoutAll']);
            Route::post('refresh', [AuthController::class, 'refresh']); // optionnel
        });
    });

});