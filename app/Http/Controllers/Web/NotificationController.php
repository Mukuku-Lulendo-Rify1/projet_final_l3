<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index()
    {
        $upcoming = DB::table('rendez_vous')
            ->where('date_rdv', '>=', date('Y-m-d'))
            ->get();

        return view('notifications.index', compact('upcoming'));
    }
}