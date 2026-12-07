<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;

class EntreprisePubliqueController extends Controller
{
    public function index(Request $request)
    {
        $domaines = Utilisateur::entreprisesValidees()
            ->whereNotNull('domaine_travail')->distinct()->orderBy('domaine_travail')->pluck('domaine_travail');

        $entreprises = Utilisateur::entreprisesValidees()
            ->withCount('offres')
            ->when($request->filled('q'), fn ($q) => $q->where('nom', 'like', '%' . $request->q . '%'))
            ->when($request->filled('domaine'), fn ($q) => $q->where('domaine_travail', $request->domaine))
            ->orderByDesc('offres_count')
            ->orderBy('nom')
            ->paginate(12)
            ->withQueryString();

        return view('entreprises.index', compact('entreprises', 'domaines'));
    }

    public function show($id)
    {
        $entreprise = Utilisateur::entreprisesValidees()->findOrFail($id);
        $offres = $entreprise->offres()->withCount('candidatures')->latest()->get();

        return view('entreprises.show', compact('entreprise', 'offres'));
    }
}
