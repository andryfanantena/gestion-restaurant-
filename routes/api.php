<?php

use App\Http\Controllers\Api\TableController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes API - Plan de salle
|--------------------------------------------------------------------------
|
| Rappel Laravel 11/12/13 : le fichier routes/api.php n'est plus chargé
| automatiquement. Il doit être déclaré dans bootstrap/app.php :
|
|   ->withRouting(
|       web: __DIR__.'/../routes/web.php',
|       api: __DIR__.'/../routes/api.php',
|       commands: __DIR__.'/../routes/console.php',
|       health: '/up',
|   )
|
*/

//Route::middleware('auth:sanctum')->group(function () {

    Route::get('/tables', [TableController::class, 'index'])
        ->name('api.tables.index');

    Route::get('/tables/{table}', [TableController::class, 'show'])
        ->name('api.tables.show');

    Route::patch('/tables/{table}/statut', [TableController::class, 'updateStatut'])
        ->name('api.tables.update-statut');

//});
