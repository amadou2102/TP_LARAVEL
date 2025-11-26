<?php
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\EtudiantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route par défaut (facultatif, mais souvent présent)
Route::get('/', function () {
    return view('welcome'); // Ou rediriger vers la liste des filières
});

// 1. Routes pour la gestion des filières (CRUD complet sauf show, edit, update)
Route::resource('filieres', FiliereController::class)->except(['show', 'edit', 'update']);

// 2. Routes pour la gestion des étudiants (CRUD complet sauf show, edit, update)
Route::resource('etudiants', EtudiantController::class)->except(['show', 'edit', 'update']);