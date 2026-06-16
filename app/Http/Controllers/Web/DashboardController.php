<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // 👮 ADMIN
   public function admin()
{
    $patients = DB::table('patients')->count();

    $medecins = DB::table('medecins')->count();

    $rendezvous = DB::table('rendez_vous')->count();

    $consultations = DB::table('consultations')->count();

    return view('dashboard.admin', compact(

        'patients',

        'medecins',

        'rendezvous',

        'consultations'
    ));
}

    // 🧑‍⚕️ MEDECIN
    public function medecin()
{
    // 1. récupérer le médecin connecté
    $medecin = DB::table('medecins')
        ->where('user_id', session('user_id'))
        ->first();

    // 2. sécurité
    if(!$medecin){
        abort(403);
    }

    // 3. rendez-vous du médecin
    $rendezvous = DB::table('rendez_vous')
        ->where('medecin_id', $medecin->id)
        ->get();

    // 4. stats
    $en_attente = DB::table('rendez_vous')
        ->where('medecin_id', $medecin->id)
        ->where('statut', 'En attente')
        ->count();

    $termines = DB::table('rendez_vous')
        ->where('medecin_id', $medecin->id)
        ->where('statut', 'Terminé')
        ->count();

    // 5. view
    return view('dashboard.medecin', compact(
        'rendezvous',
        'en_attente',
        'termines'
    ));
 }

    // 🧑 PATIENT
     public function patient()
{

    $patient = DB::table('patients')

        ->where('users_id', session('user_id'))

        ->first();


    if(!$patient){

        abort(403);
    }


    $rendezvous = DB::table('rendez_vous')

        ->join(
            'medecins',
            'rendez_vous.medecin_id',
            '=',
            'medecins.id'
        )

        ->where(
            'rendez_vous.patient_id',
            $patient->id
        )

        ->select(

            'rendez_vous.*',

            'medecins.nom as medecin_nom',

            'medecins.prenom as medecin_prenom'
        )

        ->get();


    $medecins = DB::table('medecins')->get();

    return view(
        'dashboard.patient',
        compact(
            'rendezvous',
            'medecins'
        )
    );
} 
}