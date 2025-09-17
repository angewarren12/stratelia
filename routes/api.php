<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PowerBiController;
use App\Http\Controllers\Api\PowerBiObjectifsStrategiquesController;
use App\Http\Controllers\Api\PowerBiObjectifsSpecifiquesController;
use App\Http\Controllers\Api\PowerBiActionsController;
use App\Http\Controllers\Api\PowerBiSousActionsController;
use App\Http\Controllers\Api\PowerBiActivitiesController;
use App\Http\Controllers\Api\SousActionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Routes publiques (sans authentification)
Route::get('/powerbi/api-keys', [PowerBiController::class, 'apiKeys']);

// Routes protégées par clé API
Route::middleware(['api.key'])->group(function () {
    
    // Santé de l'API
    Route::get('/powerbi/health', [PowerBiController::class, 'health']);
    
    // Piliers
    Route::get('/powerbi/piliers', [PowerBiController::class, 'piliers']);
    Route::get('/powerbi/piliers/{code}', [PowerBiController::class, 'pilierDetails']);
    Route::get('/powerbi/piliers/{code}/hierarchy', [PowerBiController::class, 'pilierHierarchy']);
    
    // Objectifs Stratégiques
    Route::get('/powerbi/objectifs-strategiques', [PowerBiObjectifsStrategiquesController::class, 'index']);
    Route::get('/powerbi/objectifs-strategiques/{code}', [PowerBiObjectifsStrategiquesController::class, 'show']);
    Route::get('/powerbi/objectifs-strategiques/{code}/hierarchy', [PowerBiObjectifsStrategiquesController::class, 'hierarchy']);
    
    // Objectifs Spécifiques
    Route::get('/powerbi/objectifs-specifiques', [PowerBiObjectifsSpecifiquesController::class, 'index']);
    Route::get('/powerbi/objectifs-specifiques/{code}', [PowerBiObjectifsSpecifiquesController::class, 'show']);
    Route::get('/powerbi/objectifs-specifiques/{code}/hierarchy', [PowerBiObjectifsSpecifiquesController::class, 'hierarchy']);
    
    // Actions
    Route::get('/powerbi/actions', [PowerBiActionsController::class, 'index']);
    Route::get('/powerbi/actions/{code}', [PowerBiActionsController::class, 'show']);
    Route::get('/powerbi/actions/{code}/hierarchy', [PowerBiActionsController::class, 'hierarchy']);
    
    // Sous-actions
    Route::get('/powerbi/sous-actions', [PowerBiSousActionsController::class, 'index']);
    Route::get('/powerbi/sous-actions/{code}', [PowerBiSousActionsController::class, 'show']);
    Route::get('/powerbi/sous-actions/{code}/hierarchy', [PowerBiSousActionsController::class, 'hierarchy']);
    Route::get('/powerbi/sous-actions/{code}/activities', [PowerBiSousActionsController::class, 'activities']);
    
    // Activités
    Route::get('/powerbi/activities', [PowerBiActivitiesController::class, 'index']);
    Route::get('/powerbi/activities/{id}', [PowerBiActivitiesController::class, 'show']);
});

// API simple pour les sous-actions (sans authentification)
Route::prefix('sous-actions')->group(function () {
    Route::get('/', [SousActionController::class, 'index']);
    Route::get('/hierarchy', [SousActionController::class, 'getHierarchy']);
});

// Route de test pour vérifier que l'API fonctionne
Route::get('/test', function () {
    return response()->json([
        'message' => 'API Stratelia Power BI est opérationnelle',
        'version' => '2.0.0',
        'timestamp' => now()->toISOString()
    ]);
});

