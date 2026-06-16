<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = DB::table('patients')->get();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        DB::table('patients')->insert([
            'users_id' => session('user_id'),
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/patients');
    }
    public function edit($id)
{
    $patient = DB::table('patients')
        ->where('id', $id)
        ->first();

    return view('patients.edit', compact('patient'));
}


    public function update(Request $request, $id)
    {
        DB::table('patients')->where('id', $id)->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'updated_at' => now(),
        ]);

        return redirect('/patients');
    }

    public function destroy($id)
    {
        DB::table('patients')->where('id', $id)->delete();
        return redirect('/patients');
    }
}  