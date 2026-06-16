<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class LogoutController extends Controller
{
    public function logout()
    {
        // Supprime toutes les données de session
        Session::flush();

        // Redirection vers la page de login
        return redirect('/login')->with('success', 'Vous êtes déconnecté avec succès.');
    }
}