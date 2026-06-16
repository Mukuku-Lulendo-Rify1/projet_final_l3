<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        $userId = session('user_id');

        $user = DB::table('users')->where('id', $userId)->first();

        if (!$user || $user->role !== $role) {
            return redirect('/login')->with('error', 'Accès refusé');
        }

        return $next($request);
    }
}