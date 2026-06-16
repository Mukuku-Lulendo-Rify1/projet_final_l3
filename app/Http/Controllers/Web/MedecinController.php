<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index()
    {
         $medecins = DB::table('medecins')
            ->join('specialites', 'medecins.specialite_id', '=', 'specialites.id')
            ->select('medecins.nom','medecins.prenom','specialites.nom as specialite')
            ->get();

       return view('medecins.index', compact('medecins'));

    }

    public function create()
    {
        $specialites = DB::table('specialites')->get();
        return view('medecins.create', compact('specialites'));
    }

    public function store(Request $request)
    {
        DB::table('medecins')->insert([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'specialite_id' => $request->specialite_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return redirect('/medecins');
    }

    public function edit($id)
    {
        $medecin = DB::table('medecins')->where('id', $id)->first();
        $specialites = DB::table('specialites')->get();

        return view('medecins.edit', compact('medecin', 'specialites'));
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

        return redirect('/medecins');
    }

    public function destroy($id)
    {
        DB::table('medecins')->where('id', $id)->delete();
        return redirect('/medecins');
    }
}