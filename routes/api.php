<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\PatientApiController;
use App\Http\Controllers\Api\MedecinApiController;
use App\Http\Controllers\Api\RendezVousApiController;
use App\Http\Controllers\Api\ConsultationApiController;
use App\Http\Controllers\Api\SpecialiteApiController;

/*
|--------------------------------------------------------------------------
| API Resources
|--------------------------------------------------------------------------
*/

Route::apiResource('patients', PatientApiController::class);

Route::apiResource('medecins', MedecinApiController::class);

Route::apiResource('rendezvous', RendezVousApiController::class);

Route::apiResource('consultations', ConsultationApiController::class);

Route::apiResource('specialites', SpecialiteApiController::class);