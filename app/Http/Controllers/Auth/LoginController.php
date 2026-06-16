<?php
namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
   public function login(Request $request)
{

    $user = DB::table('users')

        ->where('email', $request->email)

        ->first();


    if($user && Hash::check($request->password, $user->password))
    {

        session([

            'user_id' => $user->id,

            'user_name' => $user->name,

            'role' => $user->role
        ]);


        return match ($user->role) {

            'admin' => redirect('/dashboard/admin'),

            'medecin' => redirect('/dashboard/medecin'),

            'patient' => redirect('/dashboard/patient'),

            default => redirect('/login')
        };
    }

    return back()->withErrors([

        'email' => 'Email ou mot de passe incorrect'
    ]);
}
    public function showLogin()
    {
        return view('auth.login');
    }
}