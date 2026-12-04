<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidature;
use App\Models\Offre;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    // Afficher la page de postulation (si utilisée)
    public function postuler($offre_id)
    {
        $offre = Offre::with('entreprise')->findOrFail($offre_id);
        return view('etudiant.postuler', compact('offre'));
    }

    // Enregistrer la candidature
    public function store(Request $request)
    {
        $request->validate([
            'offre_id' => 'required|exists:offres,id',
            'cv' => 'required|file|mimes:pdf|max:2048',
            'motivation' => 'required|string',
        ]);

        $candidature = new Candidature();
        $candidature->etudiant_id = Auth::id();
        $candidature->offre_id = $request->offre_id;
        $candidature->lettre_motivation = $request->motivation;
        $candidature->cv = $request->file('cv')->store('cv', 'public');
        $candidature->statut = 'en attente';

        // ✅ Enregistrement effectif en base de données
        $candidature->save();

        return redirect()->route('etudiant.trouver_stage')->with('success', 'Votre candidature a été envoyée.');
    }

    // Afficher les candidatures de l’étudiant connecté
    public function mesCandidatures()
    {
        $candidatures = Candidature::with(['offre', 'offre.entreprise'])
            ->where('etudiant_id', Auth::id())
            ->latest()
            ->get();

        return view('etudiant.mes_candidatures', compact('candidatures'));
    }
}



