<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use Illuminate\Http\Request;

class OffreController extends Controller
{
    public function index(Request $request)
    {
        $offres = Offre::with('entreprise')
            ->withCount('candidatures')
            ->filtrer($request)
            ->paginate(9)
            ->withQueryString();

        $specialites = Offre::whereNotNull('specialite')->distinct()->orderBy('specialite')->pluck('specialite');
        $lieux = Offre::select('lieu')->distinct()->orderBy('lieu')->pluck('lieu');

        return view('offres.index', compact('offres', 'specialites', 'lieux'));
    }

    public function show($id)
    {
        $offre = Offre::with('entreprise')->withCount('candidatures')->findOrFail($id);

        $similaires = Offre::with('entreprise')
            ->where('id', '!=', $offre->id)
            ->where('specialite', $offre->specialite)
            ->latest()
            ->take(3)
            ->get();

        $dejaPostule = auth()->check() && Candidature::where('etudiant_id', auth()->id())
            ->where('offre_id', $offre->id)
            ->exists();

        return view('offres.show', compact('offre', 'similaires', 'dejaPostule'));
    }
}
