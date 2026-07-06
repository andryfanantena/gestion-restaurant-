<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route web du plan de salle
|--------------------------------------------------------------------------
| Ajouter ces lignes dans votre fichier routes/web.php existant.
| Accessible sur : http://127.0.0.1:8000/plan-de-salle
*/

Route::get('/', function () {
    return view('welcome');
});

// ── Plan de salle (page visuelle) ──────────────────────────────────────────
Route::get('/plan-de-salle', function () {
    return view('plan-de-salle');
})->name('plan.salle');
