<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class RendezVousApiController extends Controller
{
    public function index()
    {
        return response()->json(
            DB::table('rendez_vous')
                ->join('patients', 'rendez_vous.patient_id', '=', 'patients.id')
                ->join('medecins', 'rendez_vous.medecin_id', '=', 'medecins.id')
                ->select('rendez_vous.*', 'patients.nom as patient', 'medecins.nom as medecin')
                ->get()
        );
    }

    public function store(Request $request)
    {
        $id = DB::table('rendez_vous')->insertGetId([
            'patient_id' => $request->patient_id,
            'medecin_id' => $request->medecin_id,
            'date_rdv' => $request->date_rdv,
            'heure_rdv' => $request->heure_rdv,
            'statut' => $request->statut,
            'motif' => $request->motif,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('rendez_vous')->where('id', $id)->first(), 201);
    }

    public function show($id)
    {
        return response()->json(DB::table('rendez_vous')->where('id', $id)->first());
    }

    public function update(Request $request, $id)
    {
        DB::table('rendez_vous')->where('id', $id)->update([
            'patient_id' => $request->patient_id,
            'medecin_id' => $request->medecin_id,
            'date_rdv' => $request->date_rdv,
            'heure_rdv' => $request->heure_rdv,
            'statut' => $request->statut,
            'motif' => $request->motif,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Rendez-vous mis à jour']);
    }

    public function destroy($id)
    {
        DB::table('rendez_vous')->where('id', $id)->delete();
        return response()->json(['message' => 'Supprimé']);
    }
}