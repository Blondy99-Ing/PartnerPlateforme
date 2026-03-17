<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Auth\WebAuthController;
use App\Http\Controllers\Web\DashboardController;

Route::get('/', fn () => view('welcome'));

/**
 * Routes accessibles uniquement si l'utilisateur n'est PAS connecté.
 */
Route::middleware('guest')->group(function () {

    /**
     * Page login (Blade)
     */
    Route::get('/login', [LoginController::class, 'show'])->name('login');

    /**
     * Login web sécurisé :
     * - crée une session Laravel (cookie HTTPOnly)
     * - n'expose AUCUN token au navigateur
     * - throttle anti brute force
     */
    Route::post('/web/auth/login', [WebAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('web.auth.login');
});

/**
 * Logout web : seulement si connecté
 */
Route::post('/web/auth/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('web.auth.logout');

/**
 * Pages protégées par session
 */
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});