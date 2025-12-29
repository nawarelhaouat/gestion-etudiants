<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EtudiantController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    // Si déjà connecté, aller directement à la liste des étudiants
    if (Auth::check()) {
        return redirect()->route('etudiants.index');
    }
    return view('auth.login');
});

// Routes d'authentification
require __DIR__.'/auth.php';

// Routes protégées
Route::middleware(['auth'])->group(function () {

    // CRUD complet pour les étudiants
    Route::resource('etudiants', EtudiantController::class);

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});