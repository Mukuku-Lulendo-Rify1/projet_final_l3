<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpecialiteApiController extends Controller
{
    public function index()
    {
        return response()->json(DB::table('specialites')->get());
    }

    public function store(Request $request)
    {
        $id = DB::table('specialites')->insertGetId([
            'nom' => $request->nom,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(
            DB::table('specialites')->where('id', $id)->first(),
            201
        );
    }

    public function show($id)
    {
        return response()->json(
            DB::table('specialites')->where('id', $id)->first()
        );
    }

    public function update(Request $request, $id)
    {
        DB::table('specialites')->where('id', $id)->update([
            'nom' => $request->nom,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Spécialité mise à jour']);
    }

    public function destroy($id)
    {
        DB::table('specialites')->where('id', $id)->delete();
        return response()->json(['message' => 'Supprimée']);
    }
}