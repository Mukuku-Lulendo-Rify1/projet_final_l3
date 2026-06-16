<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RendezVousController extends Controller
{
  public function index()
{

    // =========================
    // ADMIN
    // =========================
    if(session('role') == 'admin')
    {

        $rendezvous = DB::table('rendez_vous')

            ->join(
                'patients',
                'rendez_vous.patient_id',
                '=',
                'patients.id'
            )

            ->join(
                'medecins',
                'rendez_vous.medecin_id',
                '=',
                'medecins.id'
            )

            ->select(

                'rendez_vous.*',

                'patients.nom as patient',

                'medecins.nom as medecin'
            )

            ->get();
    }


    // =========================
    // PATIENT
    // =========================
    elseif(session('role') == 'patient')
    {

        $patient = DB::table('patients')

            ->where(
                'users_id',
                session('user_id')
            )

            ->first();


        if(!$patient){

            abort(403);
        }


        $rendezvous = DB::table('rendez_vous')

            ->join(
                'patients',
                'rendez_vous.patient_id',
                '=',
                'patients.id'
            )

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

                'patients.nom as patient',

                'medecins.nom as medecin'
            )

            ->get();
    }


    // =========================
    // MEDECIN
    // =========================
    elseif(session('role') == 'medecin')
    {

        $medecin = DB::table('medecins')

            ->where(
                'user_id',
                session('user_id')
            )

            ->first();


        if(!$medecin){

            abort(403);
        }


        $rendezvous = DB::table('rendez_vous')

            ->join(
                'patients',
                'rendez_vous.patient_id',
                '=',
                'patients.id'
            )

            ->join(
                'medecins',
                'rendez_vous.medecin_id',
                '=',
                'medecins.id'
            )

            ->where(
                'rendez_vous.medecin_id',
                $medecin->id
            )

            ->select(

                'rendez_vous.*',

                'patients.nom as patient',

                'medecins.nom as medecin'
            )

            ->get();
    }

    else{

        abort(403);
    }


    return view(
        'rendezvous.index',
        compact('rendezvous')
    );
}

    public function create()
    {
        return view('rendezvous.create', [
            'patients' => DB::table('patients')->get(),
            'medecins' => DB::table('medecins')->get()
        ]);
    }

  public function store(Request $request)
{
    // validation
    $request->validate([

        'nom' => 'required',

        'prenom' => 'required',

        'telephone' => 'required',

        'motif' => 'required',
    ]);

    /*
    |--------------------------------------------------------------------------
    | 1. Déterminer spécialité selon motif
    |--------------------------------------------------------------------------
    */

    $motif = strtolower($request->motif);

    $specialiteId = null;

    // neurologie
    if (
        str_contains($motif, 'tête') ||
        str_contains($motif, 'migraine') ||
        str_contains($motif, 'cerveau')
    ) {

        $specialiteId = 1;
    }

    // cardiologie
    elseif (
        str_contains($motif, 'coeur') ||
        str_contains($motif, 'poitrine')
    ) {

        $specialiteId = 2;
    }

    // dentiste
    elseif (
        str_contains($motif, 'dent')
    ) {

        $specialiteId = 3;
    }

    // généraliste par défaut
    else {

        $specialiteId = 4;
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Trouver un médecin disponible
    |--------------------------------------------------------------------------
    */

    $medecin = DB::table('medecins')

        ->where('specialite_id', $specialiteId)

        ->first();

    if (!$medecin) {

        return back()->with(
            'error',
            'Aucun médecin disponible'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Générer date automatique
    |--------------------------------------------------------------------------
    */

    $date = now()->addDay()->format('Y-m-d');

    /*
    |--------------------------------------------------------------------------
    | 4. Générer heure automatique
    |--------------------------------------------------------------------------
    */

    $heure = '09:00';

    /*
    |--------------------------------------------------------------------------
    | 5. Récupérer patient connecté
    |--------------------------------------------------------------------------
    */

    // 🔎 récupérer patient connecté
$patient = DB::table('patients')
    ->where('users_id', session('user_id'))
    ->first();

// 🚨 sécurité
if (!$patient) {
    return back()->with('error', 'Patient introuvable. Reconnectez-vous.');
}

// 🔎 médecin selon spécialité
$medecin = DB::table('medecins')
    ->where('specialite_id', $specialiteId)
    ->first();

// 🚨 sécurité
if (!$medecin) {
    return back()->with('error', 'Aucun médecin disponible pour ce motif.');
}
     // 6. Création rendez-vous

    DB::table('rendez_vous')->insert([

    'patient_id' => $patient->id,

    'medecin_id' => $medecin->id,

    'date_rdv' => $date,

    'heure_rdv' => $heure,

    'motif' => $request->motif,

    'statut' => 'En attente',

    'created_at' => now(),
    'updated_at' => now(),
     'nom' => $request->nom,
]);

    return redirect('/dashboard/patient')

        ->with(
            'success',
            'Rendez-vous programmé automatiquement'
        );
}
      /*
    |--------------------------------------------------------------------------
    | CONFIRMER RDV
    |--------------------------------------------------------------------------
    */

    public function confirmer($id)
{

    // ADMIN
    if(session('role') == 'admin')
    {

        DB::table('rendez_vous')

            ->where('id', $id)

            ->update([

                'statut' => 'Confirmé'
            ]);

        return back();
    }


    // MEDECIN
    elseif(session('role') == 'medecin')
    {

        $medecin = DB::table('medecins')

            ->where(
                'user_id',
                session('user_id')
            )

            ->first();


        if(!$medecin){

            abort(403);
        }


        DB::table('rendez_vous')

            ->where('id', $id)

            ->where(
                'medecin_id',
                $medecin->id
            )

            ->update([

                'statut' => 'Confirmé'
            ]);

        return back();
    }


    abort(403);
}

    public function annuler($id)
{

    // ADMIN
    if(session('role') == 'admin')
    {

        DB::table('rendez_vous')

            ->where('id', $id)

            ->update([

                'statut' => 'Annulé'
            ]);

        return back();
    }


    // MEDECIN
    elseif(session('role') == 'medecin')
    {

        $medecin = DB::table('medecins')

            ->where(
                'user_id',
                session('user_id')
            )

            ->first();


        if(!$medecin){

            abort(403);
        }


        DB::table('rendez_vous')

            ->where('id', $id)

            ->where(
                'medecin_id',
                $medecin->id
            )

            ->update([

                'statut' => 'Annulé'
            ]);

        return back();
    }


    abort(403);
}
    public function destroy($id)
    {
        DB::table('rendez_vous')->where('id', $id)->delete();
        return redirect()->Route('rendezvous.index');
    }
}