<?php

use App\Http\Controllers\DisponibilteController;
use App\Http\Controllers\JustificatifController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\RendezvousController;
use App\Http\Controllers\SpecialiteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/rendezvous', RendezvousController::class);
Route::apiResource('/paiement', PaiementController::class);
Route::apiResource('/notifications', NotificationController::class);
Route::apiResource('/justificatif', JustificatifController::class);
Route::apiResource('/disponibilite', DisponibilteController::class);
Route::apiResource('/medecin', MedecinController::class);
Route::apiResource('/specialite', SpecialiteController::class);

