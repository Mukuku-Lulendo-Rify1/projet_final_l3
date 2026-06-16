<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultationApiController extends Controller
{
    public function index()
    {
        return response()->json(
            DB::table('consultations')
                ->join('rendez_vous', 'consultations.rendez_vous_id', '=', 'rendez_vous.id')
                ->join('patients', 'rendez_vous.patient_id', '=', 'patients.id')
                ->join('medecins', 'rendez_vous.medecin_id', '=', 'medecins.id')
                ->select(
                    'consultations.*',
                    'patients.nom as patient',
                    'medecins.nom as medecin'
                )
                ->get()
        );
    }

    public function store(Request $request)
    {
        $id = DB::table('consultations')->insertGetId([
            'rendez_vous_id' => $request->rendez_vous_id,
            'diagnostic' => $request->diagnostic,
            'traitement' => $request->traitement,
            'observation' => $request->observation,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(
            DB::table('consultations')->where('id', $id)->first(),
            201
        );
    }

    public function show($id)
    {
        return response()->json(
            DB::table('consultations')->where('id', $id)->first()
        );
    }

    public function update(Request $request, $id)
    {
        DB::table('consultations')->where('id', $id)->update([
            'rendez_vous_id' => $request->rendez_vous_id,
            'diagnostic' => $request->diagnostic,
            'traitement' => $request->traitement,
            'observation' => $request->observation,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Consultation mise à jour']);
    }

    public function destroy($id)
    {
        DB::table('consultations')->where('id', $id)->delete();
        return response()->json(['message' => 'Supprimée']);
    }
}