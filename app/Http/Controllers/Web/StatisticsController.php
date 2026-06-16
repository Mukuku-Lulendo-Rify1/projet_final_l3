<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index()
    {
        $topMedecins = DB::table('rendez_vous')
            ->join('medecins', 'rendez_vous.medecin_id', '=', 'medecins.id')
            ->select('medecins.nom', DB::raw('COUNT(*) as total'))
            ->groupBy('medecins.nom')
            ->orderByDesc('total')
            ->get();

        $annulations = DB::table('rendez_vous')
            ->where('statut', 'annulé')
            ->count();

        $confirmes = DB::table('rendez_vous')
            ->where('statut', 'confirmé')
            ->count();

        return view('statistics.index', compact(
            'topMedecins',
            'annulations',
            'confirmes'
        ));
    }
}