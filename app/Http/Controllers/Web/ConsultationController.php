<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | LISTE DES CONSULTATIONS
    |--------------------------------------------------------------------------
    */

    public function index()
    {

        $consultations = DB::table('consultations')

            ->join(
                'rendez_vous',
                'consultations.rendez_vous_id',
                '=',
                'rendez_vous.id'
            )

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

                'consultations.*',

                'patients.nom as patient',

                'patients.prenom as patient_prenom',

                'medecins.nom as medecin',

                'medecins.prenom as medecin_prenom',

                'rendez_vous.date_rdv'
            )

            ->orderByDesc('consultations.id')

            ->get();

        return view(
            'consultations.index',
            compact('consultations')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {

        $rendezvous = DB::table('rendez_vous')->get();

        return view(
            'consultations.create',
            compact('rendezvous')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER CONSULTATION
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {

        $request->validate([

            'rendez_vous_id' => 'required',

            'diagnostic' => 'required',

            'traitement' => 'required',
        ]);


        DB::table('consultations')->insert([

            'rendez_vous_id' => $request->rendez_vous_id,

            'diagnostic' => $request->diagnostic,

            'traitement' => $request->traitement,

            'observation' => $request->observation,

            'date_consultation' => now(),

            'created_at' => now(),

            'updated_at' => now(),
        ]);


        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUT RDV
        |--------------------------------------------------------------------------
        */

        DB::table('rendez_vous')

            ->where('id', $request->rendez_vous_id)

            ->update([

                'statut' => 'Terminé'
            ]);


        return redirect()

            ->Route('consultations.index')

            ->with(
                'success',
                'Consultation ajoutée avec succès'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE CONSULTATION
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {

        DB::table('consultations')

            ->where('id', $id)

            ->delete();

        return redirect()

            ->route('consultations.index')

            ->with(
                'success',
                'Consultation supprimée'
            );
    }
}