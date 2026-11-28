<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\PresenceController;
use Illuminate\Support\Facades\Route;

//redirection de base
Route::get('/', function() { return redirect()->route('login');});

// INSCRIPTION
Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);

// CONNEXION
Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AuthController::class, 'login']);


//groupe authentifié
Route::middleware('auth')->group(function () {
// DECONNEXION
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

// TABLEAU DE BORD
Route::get('/dashboard', [EtudiantController::class, 'dashboard'])->name('dashboard');

//creer un new etudiant
Route::get('/create', [EtudiantController::class, 'create'])->name('creer');
Route::post('/store', [EtudiantController::class, 'store'])->name('store');

//faire des modif
Route::get('/edit/{id}', [EtudiantController::class, 'edit'])->name('edit');
Route::put('/update/{id}', [EtudiantController::class, 'update'])->name('update');

//supprimer et montrer
Route::get('/show/{id}', [EtudiantController::class, 'show'])->name('show');
Route::delete('/destroy/{id}', [EtudiantController::class, 'destroy'])->name('destroy');


//afficher appel
Route::get('/appel', [PresenceController::class, 'appel'])->name('appel');

//marquer la presence 
Route::post('/store_presence', [PresenceController::class, 'store'])->name('store_presence');

//pour l'historique
Route::get('/historique', [HistoriqueController::class, 'index'])->name('historique');
});