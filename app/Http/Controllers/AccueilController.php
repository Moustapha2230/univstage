<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\Utilisateur;

class AccueilController extends Controller
{
    public function index()
    {
        $offres = Offre::with('entreprise')->latest()->take(6)->get();

        $entreprises = Utilisateur::where('role', 'entreprise')
            ->withCount('offres')
            ->orderByDesc('offres_count')
            ->take(8)
            ->get();

        $specialites = Offre::whereNotNull('specialite')
            ->selectRaw('specialite, count(*) as total')
            ->groupBy('specialite')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        $lieux = Offre::select('lieu')->distinct()->orderBy('lieu')->pluck('lieu');

        $stats = [
            'offres' => Offre::count(),
            'entreprises' => Utilisateur::where('role', 'entreprise')->count(),
            'etudiants' => Utilisateur::where('role', 'etudiant')->count(),
            'candidatures' => Candidature::count(),
        ];

        return view('welcome', compact('offres', 'entreprises', 'specialites', 'lieux', 'stats'));
    }
}
