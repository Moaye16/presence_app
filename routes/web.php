<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// INSCRIPTION
Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);

// CONNEXION
Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login']);

// DECONNEXION
Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth');

// TABLEAU DE BORD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');