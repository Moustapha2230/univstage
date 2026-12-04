<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;
use App\Models\Candidature;
use Illuminate\Support\Facades\Auth;

class EntrepriseController extends Controller
{
    // Afficher toutes les offres de l'entreprise connectée
    public function index()
    {
        $offres = Offre::where('entreprise_id', Auth::id())->latest()->get();
        return view('entreprise.offres.index', compact('offres'));
    }

    // Afficher le formulaire de création d'une offre
    public function create()
    {
        $specialites = [
            'Informatique', 'Communication', 'Marketing', 'Finance',
            'Ressources Humaines', 'Logistique', 'Design', 'Droit',
            'Génie Civil', 'Électronique', 'IA & Data Science'
        ];

        return view('entreprise.offres.create', compact('specialites'));
    }

    // Enregistrer une nouvelle offre
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string',
            'specialite' => 'required|string',
            'description' => 'required|string',
            'lieu' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        Offre::create([
            'titre' => $request->titre,
            'specialite' => $request->specialite,
            'description' => $request->description,
            'lieu' => $request->lieu,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'entreprise_id' => auth()->id(),
        ]);

        return redirect()->route('entreprise.offres.index')->with('success', 'Offre créée avec succès.');
    }

    // Afficher le formulaire d'édition d'une offre
    public function edit($id)
    {
        $offre = Offre::where('id', $id)->where('entreprise_id', Auth::id())->firstOrFail();
        return view('entreprise.offres.edit', compact('offre'));
    }

    // Mettre à jour une offre
    public function update(Request $request, $id)
    {
        $offre = Offre::where('id', $id)->where('entreprise_id', Auth::id())->firstOrFail();

        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'lieu' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'specialite' => 'required|string',

        ]);

        $offre->update([
            'titre' => $request->titre,
            'specialite' => $request->specialite,
            'description' => $request->description,
            'lieu' => $request->lieu,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);


        return redirect()->route('entreprise.offres.index')->with('success', 'Offre mise à jour avec succès.');
    }

    // Supprimer une offre
    public function destroy($id)
    {
        $offre = Offre::findOrFail($id);

        if ($offre->entreprise_id !== auth()->id()) {
            abort(403);
        }

        $offre->delete();

        return redirect()->route('entreprise.offres.index')->with('success', 'Offre supprimée avec succès.');
    }

    // Voir toutes les candidatures reçues pour toutes les offres de l'entreprise
    public function candidatures()
    {
        $entrepriseId = auth()->id();

        $candidatures = Candidature::with(['etudiant', 'offre'])
            ->whereHas('offre', function ($query) use ($entrepriseId) {
                $query->where('entreprise_id', $entrepriseId);
            })->get();

        return view('entreprise.offres.candidatures_globales', compact('candidatures'));
    }

    // Action sur une candidature
public function actionCandidature(Request $request, $id)
{
    $candidature = Candidature::findOrFail($id);

    $request->validate([
        'action' => 'required|in:valider,refuser,entretien'
    ]);

    $candidature->statut = $request->action;
    $candidature->save();

    // Si la candidature est validée, on met à jour l'insertion professionnelle de l'étudiant
    if ($request->action === 'valider') {
        $etudiant = $candidature->etudiant;
        if ($etudiant) {
            $etudiant->insertion_professionnelle = true;
            $etudiant->save();
        }
    }

    return back()->with('success', 'Statut mis à jour avec succès.');
}


    // Voir le profil de l'entreprise
    public function profil()
    {
        $entreprise = auth()->user();
        return view('entreprise.profile', compact('entreprise'));
    }

    // Formulaire d'édition du profil
    public function editProfil()
    {
        $entreprise = auth()->user();
        return view('entreprise.edit_profil', compact('entreprise'));
    }

    // Mettre à jour le profil
    public function updateProfil(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email',
            'domaine' => 'nullable|string',
            'adresse' => 'nullable|string',
        ]);

        $entreprise = auth()->user();
        $entreprise->update($request->only('nom', 'prenom', 'email', 'domaine', 'adresse'));

        return redirect()->route('entreprise.profil')->with('success', 'Profil mis à jour avec succès.');
    }
}


