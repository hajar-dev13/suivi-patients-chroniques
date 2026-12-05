<?php

use App\Http\Controllers\Api\CompteController;
use App\Http\Controllers\Api\TransfertController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\MedecinController;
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

    // Tout utilisateur connecté
    Route::get('/dashboard', [DashboardController::class, 'index']);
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

    // Médecin seulement : ses patients et leurs soins
    Route::middleware('role:MEDECIN')->group(function () {
        Route::apiResource('patients', PatientController::class);
        Route::apiResource('traitements', TraitementController::class)->only(['store', 'update', 'destroy']);
        Route::post('/traitements/{traitement}/terminer', [TraitementController::class, 'terminer']);

        Route::apiResource('consultations', ConsultationController::class)->only(['update', 'destroy']);
        Route::post('/consultations/{consultation}/confirmer', [ConsultationController::class, 'confirmer']);
        Route::post('/consultations/{consultation}/terminer', [ConsultationController::class, 'terminer']);
        Route::put('/compte/mot-de-passe', [CompteController::class, 'motDePasse']); 
        });

    // Médecin et administrateur : exports (l'administrateur seulement les statistiques)
    Route::middleware('role:MEDECIN,ADMIN')->group(function () {
        Route::get('/export/{type}', [ExportController::class, 'telecharger'])
            ->whereIn('type', ['patients', 'mesures', 'statistiques']);
    });

    // Administrateur seulement : gestion des médecins
    Route::middleware('role:ADMIN')->group(function () {
        Route::apiResource('medecins', MedecinController::class);
        Route::post('/patients/{patient}/transfert', [TransfertController::class, 'patient']);
        Route::post('/medecins/{medecin}/transfert', [TransfertController::class, 'tous']);
                Route::post('/medecins/{medecin}/identifiants', [MedecinController::class, 'renvoyerIdentifiants']);
        });
});