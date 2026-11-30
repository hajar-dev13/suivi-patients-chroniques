<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\MesureController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\RappelController;
use App\Http\Controllers\Api\TraitementController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['message' => 'API Suivi Patients OK']);
});

// Route publique : 10 tentatives par minute au maximum
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Routes réservées aux utilisateurs connectés (token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Notifications : tout utilisateur connecté (chacun ne voit que les siennes)
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{notification}/lue', [NotificationController::class, 'marquerLue']);

    // Patient et médecin
    Route::middleware('role:PATIENT,MEDECIN')->group(function () {
        Route::apiResource('mesures', MesureController::class)->only(['index', 'show']);
        Route::apiResource('traitements', TraitementController::class)->only(['index', 'show']);
        Route::post('/rappels/{rappel}/declencher', [RappelController::class, 'declencher']);

        Route::apiResource('consultations', ConsultationController::class)->only(['index', 'show', 'store']);
        Route::post('/consultations/{consultation}/annuler', [ConsultationController::class, 'annuler']);
    });

    // Patient seulement
    Route::middleware('role:PATIENT')->group(function () {
        Route::apiResource('mesures', MesureController::class)->only(['store', 'update', 'destroy']);
    });

    // Médecin seulement
    Route::middleware('role:MEDECIN')->group(function () {
        Route::apiResource('patients', PatientController::class);
        Route::apiResource('traitements', TraitementController::class)->only(['store', 'update', 'destroy']);
        Route::post('/traitements/{traitement}/terminer', [TraitementController::class, 'terminer']);

        Route::apiResource('consultations', ConsultationController::class)->only(['update', 'destroy']);
        Route::post('/consultations/{consultation}/confirmer', [ConsultationController::class, 'confirmer']);
        Route::post('/consultations/{consultation}/terminer', [ConsultationController::class, 'terminer']);
    });
});