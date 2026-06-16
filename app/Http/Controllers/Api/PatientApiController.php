<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PatientApiController extends Controller
{
    public function index()
    {
        return response()->json(DB::table('patients')->get());
    }

    public function store(Request $request)
    {
        $id = DB::table('patients')->insertGetId([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'adresse' => $request->adresse,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(DB::table('patients')->where('id', $id)->first(), 201);
    }

    public function show($id)
    {
        return response()->json(DB::table('patients')->where('id', $id)->first());
    }

    public function update(Request $request, $id)
    {
        DB::table('patients')->where('id', $id)->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'adresse' => $request->adresse,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Patient mis à jour']);
    }

    public function destroy($id)
    {
        DB::table('patients')->where('id', $id)->delete();
        return response()->json(['message' => 'Patient supprimé']);
    }
}
