<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Afficher formulaire
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
    ]);

    // 👤 création user
    $userId = DB::table('users')->insertGetId([

        'name' => $request->name,

        'email' => $request->email,

        'password' => Hash::make($request->password),

        'role' => 'patient', // IMPORTANT

        'created_at' => now(),

        'updated_at' => now(),
    ]);

    // 🧑 création patient lié au user
    DB::table('patients')->insert([

        'users_id' => $userId,

        'nom' => $request->name,

        'prenom' => $request->prenom ,

        'telephone' => $request->telephone,

        'email' => $request->email,

        'created_at' => now(),

        'updated_at' => now(),
    ]);

    return redirect('/login')
        ->with('success', 'Compte créé avec succès');
}
}