<?php

namespace App\Http\Controllers;

use App\Models\Offre;

class FavoriController extends Controller
{
    public function index()
    {
        $offres = auth()->user()->favoris()->with('entreprise')->latest('favoris.created_at')->get();

        return view('etudiant.favoris', compact('offres'));
    }

    public function basculer(Offre $offre)
    {
        $resultat = auth()->user()->favoris()->toggle($offre->id);
        $ajoute = count($resultat['attached']) > 0;

        if (request()->wantsJson()) {
            return response()->json(['favori' => $ajoute, 'titre' => $ajoute ? __('Retirer des favoris') : __('Ajouter aux favoris')]);
        }

        return back()->with('success', $ajoute ? __('Offre ajoutée à vos favoris.') : __('Offre retirée de vos favoris.'));
    }
}
