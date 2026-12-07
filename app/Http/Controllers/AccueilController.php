<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\Utilisateur;

class AccueilController extends Controller
{
    public function index()
    {
        $offres = Offre::visibles()->with('entreprise')->latest()->take(6)->get();

        $entreprises = Utilisateur::entreprisesValidees()
            ->withCount('offres')
            ->orderByDesc('offres_count')
            ->take(8)
            ->get();

        $specialites = Offre::visibles()->whereNotNull('specialite')
            ->selectRaw('specialite, count(*) as total')
            ->groupBy('specialite')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        $lieux = Offre::visibles()->select('lieu')->distinct()->orderBy('lieu')->pluck('lieu');

        $stats = [
            'offres' => Offre::visibles()->count(),
            'entreprises' => Utilisateur::entreprisesValidees()->count(),
            'etudiants' => Utilisateur::where('role', 'etudiant')->count(),
            'candidatures' => Candidature::count(),
        ];

        return view('welcome', compact('offres', 'entreprises', 'specialites', 'lieux', 'stats'));
    }
}
