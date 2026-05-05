<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\PieceController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'Inventory Management API is working']);
});

// Authentication

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/update-password', [AuthController::class, 'updatePassword']);

    // Common actions (Utilisateur)
    Route::get('/pieces/search', [PieceController::class, 'search']);
    Route::post('/mouvements/sortir', [MouvementController::class, 'store']); // sortirPiece

    // Maintenancier and above
    Route::middleware('role.maintenancier')->group(function () {
        Route::post('/notes', [NoteController::class, 'store']); // ecrireNote
    });

    // Maintenance Planner and above
    Route::middleware('role.planner')->group(function () {
        Route::apiResource('pieces', PieceController::class)->except(['index', 'show']);
        Route::get('/pieces', [PieceController::class, 'index']);
        Route::get('/pieces/{piece}', [PieceController::class, 'show']);
        Route::get('/historique', [MouvementController::class, 'index']); // consulterHistorique
        Route::get('/alertes', [AlerteController::class, 'index']); // alerteSecurite
    });

    // Chef de Maintenance only
    Route::middleware('role.chef')->group(function () {
        Route::apiResource('users', UserController::class); // creerCompte, supprimerCompte, informationUtilisateur
    });
});
