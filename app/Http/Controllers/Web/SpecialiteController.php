<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpecialiteController extends Controller
{
    public function index()
    {
        $specialites = DB::table('specialites')->get();
        return view('specialites.index', compact('specialites'));
    }

    public function create()
    {
        return view('specialites.create');
    }

    public function store(Request $request)
    {
        DB::table('specialites')->insert([
            'nom' => $request->nom,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('specialites.index');
    }

    public function edit($id)
    {
        $specialite = DB::table('specialites')->where('id', $id)->first();
        return view('specialites.edit', compact('specialite'));
    }

    public function update(Request $request, $id)
    {
        DB::table('specialites')->where('id', $id)->update([
            'nom' => $request->nom,
            'updated_at' => now(),
        ]);

        return redirect()->route('specialites.index');
    }

    public function destroy($id)
    {
        DB::table('specialites')->where('id', $id)->delete();
        return redirect()->route('specialites.index');
    }
}