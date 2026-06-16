<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers Web
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Web\DashboardController;

use App\Http\Controllers\Web\PatientController;
use App\Http\Controllers\Web\MedecinController;
use App\Http\Controllers\Web\RendezVousController;
use App\Http\Controllers\Web\SpecialiteController;

use App\Http\Controllers\Web\StatisticsController;
use App\Http\Controllers\Web\NotificationController;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
|AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
       return view('accueil');
});

Route::get('/rendezvous', function () {
    return redirect('/login');
}); 

//REGISTER
Route::get('/register', [RegisterController::class, 'showRegister']);
Route::post('/register', [RegisterController::class, 'register']);


Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::get('/logout', [LogoutController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTES PROTÉGÉES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth.check'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

     Route::middleware(['auth.check', 'role:admin'])->group(function () {

     Route::get('/dashboard/admin', [DashboardController::class, 'admin']);
     });

     Route::middleware(['auth.check', 'role:medecin'])->group(function () {

     Route::get('/dashboard/medecin', [DashboardController::class, 'medecin']);
     });

     Route::middleware(['auth.check', 'role:patient'])->group(function () {

     Route::get('/dashboard/patient', [DashboardController::class, 'patient']);
     });

    /*
    |--------------------------------------------------------------------------
    | PATIENTS
    |--------------------------------------------------------------------------
    */

    Route::get('/patients', [PatientController::class, 'index']);

    Route::get('/patients/create', [PatientController::class, 'create']);

    Route::post('/patients', [PatientController::class, 'store']);

    Route::get('/patients/{id}', [PatientController::class, 'show']);

    Route::get('/patients/{id}/edit', [PatientController::class, 'edit']);

    Route::put('/patients/{id}', [PatientController::class, 'update']);

    Route::get('/patients/delete/{id}', [PatientController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | MEDECINS
    |--------------------------------------------------------------------------
    */

    Route::get('/medecins', [MedecinController::class, 'index']);

    Route::get('/medecins/create', [MedecinController::class, 'create']);

    Route::post('/medecins', [MedecinController::class, 'store']);

    Route::get('/medecins/{id}', [MedecinController::class, 'show']);

    Route::get('/medecins/{id}/edit', [MedecinController::class, 'edit']);

    Route::put('/medecins/{id}', [MedecinController::class, 'update']);

    Route::get('/medecins/delete/{id}', [MedecinController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | RENDEZ-VOUS
    |--------------------------------------------------------------------------
    */

    //confirmation,annulation,attente du rdv
    Route::get('/rendezvous/confirmer/{id}',[RendezVousController::class, 'confirmer']);
    Route::get('/rendezvous/annuler/{id}',[RendezVousController::class, 'annuler']);
    Route::get('/rendezvous/terminer/{id}',[RendezVousController::class, 'terminer']);    



    Route::get('/rendezvous', [RendezVousController::class, 'index']);

    Route::get('/rendezvous/create', [RendezVousController::class, 'create']);

    Route::post('/rendezvous/store', [RendezVousController::class, 'store']);

    Route::get('/rendezvous/{id}', [RendezVousController::class, 'show']);

    Route::get('/rendezvous/{id}/edit', [RendezVousController::class, 'edit']);

    Route::put('/rendezvous/{id}', [RendezVousController::class, 'update']);

    Route::get('/rendezvous/delete/{id}', [RendezVousController::class, 'destroy']);


    /*
    |--------------------------------------------------------------------------
    | SPECIALITES
    |--------------------------------------------------------------------------
    */

    Route::get('/specialites', [SpecialiteController::class, 'index']);

    Route::get('/specialites/create', [SpecialiteController::class, 'create']);

    Route::post('/specialites', [SpecialiteController::class, 'store']);

    Route::get('/specialites/{id}', [SpecialiteController::class, 'show']);

    Route::get('/specialites/{id}/edit', [SpecialiteController::class, 'edit']);

    Route::put('/specialites/{id}', [SpecialiteController::class, 'update']);

    Route::get('/specialites/delete/{id}', [SpecialiteController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    */

    Route::get('/statistics', [StatisticsController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    |
    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    Route::get('/notifications', [NotificationController::class, 'index']);
});

Route::get('/services', function () {
    return view('services.index');
});