<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MedecinApiController extends Controller
{
    public function index()
    {
        $medecins = DB::table('medecins')
            ->join('specialites', 'medecins.specialite_id', '=', 'specialites.id')
            ->select('medecins.*', 'specialites.nom as specialite')
            ->get();

        return response()->json($medecins);
    }

    public function store(Request $request)
    {
        $id = DB::table('medecins')->insertGetId([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'specialite_id' => $request->specialite_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $medecin = DB::table('medecins')
            ->join('specialites', 'medecins.specialite_id', '=', 'specialites.id')
            ->select('medecins.*', 'specialites.nom as specialite')
            ->where('medecins.id', $id)
            ->first();

        return response()->json($medecin, 201);
    }

    public function show($id)
    {
        $medecin = DB::table('medecins')
            ->join('specialites', 'medecins.specialite_id', '=', 'specialites.id')
            ->select('medecins.*', 'specialites.nom as specialite')
            ->where('medecins.id', $id)
            ->first();

        return response()->json($medecin);
    }

    public function update(Request $request, $id)
    {
        DB::table('medecins')->where('id', $id)->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'specialite_id' => $request->specialite_id,
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Médecin mis à jour avec succès'
        ]);
    }

    public function destroy($id)
    {
        DB::table('medecins')->where('id', $id)->delete();

        return response()->json([
            'message' => 'Médecin supprimé avec succès'
        ]);
    }
}