<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Models\Offre;
use App\Models\Candidature;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{
    $usersCount = Utilisateur::count();
    $offresCount = Offre::count();
    $candidaturesCount = Candidature::count();

    // Statistiques supplémentaires
    $candidaturesParOffre = Offre::withCount('candidatures')->get();
    $stagesValidés = Candidature::where('statut', 'valide')->count();
    $tauxInsertion = Utilisateur::where('insertion_professionnelle', true)->count();

    return view('admin.dashboard', compact(
        'usersCount',
        'offresCount',
        'candidaturesCount',
        'candidaturesParOffre',
        'stagesValidés',
        'tauxInsertion'
    ));
}


    public function listeUtilisateurs()
    {
        $utilisateurs = Utilisateur::where('role', '!=', 'admin')->get();
        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function listeOffres()
    {
        $offres = Offre::with('entreprise')->latest()->get();
        return view('admin.offres.index', compact('offres'));
    }

    public function create()
    {
        return view('admin.utilisateurs.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255', // <- ici c'est nom
        'prenom' => 'nullable|string|max:255',
        'email' => 'required|email|unique:utilisateurs,email',
        'password' => 'required|confirmed|min:6',
        'role' => 'required|in:etudiant,enseignant,entreprise',

        'niveau_etudes' => 'nullable|string',
        'specialite' => 'nullable|string',
        'etablissement' => 'nullable|string',
        'domaine_travail' => 'nullable|string',
        'adresse' => 'nullable|string',
    ]);

    $utilisateur = new Utilisateur();
    $utilisateur->nom = $validated['nom']; // <- ici aussi
    $utilisateur->prenom = $validated['prenom'] ?? null;
    $utilisateur->email = $validated['email'];
    $utilisateur->password = bcrypt($validated['password']);
    $utilisateur->role = $validated['role'];

    if ($validated['role'] === 'etudiant') {
        $utilisateur->niveau_etude = $validated['niveau_etudes'] ?? null;
        $utilisateur->specialite = $validated['specialite'] ?? null;
        $utilisateur->etablissement = $validated['etablissement'] ?? null;
    }

    if ($validated['role'] === 'enseignant') {
        $utilisateur->specialite = $validated['specialite'] ?? null;
    }

    if ($validated['role'] === 'entreprise') {
        $utilisateur->domaine_travail = $validated['domaine_travail'] ?? null;
        $utilisateur->adresse = $validated['adresse'] ?? null;
    }

    $utilisateur->save();

    return redirect()->route('admin.utilisateurs')->with('success', 'Utilisateur créé avec succès.');
}



    public function edit($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        return view('admin.utilisateurs.edit', compact('utilisateur'));
    }

    public function update(Request $request, $id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $id,
            'role' => 'required|in:etudiant,entreprise,enseignant,admin',
        ]);

        $utilisateur->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.utilisateurs')->with('success', 'Utilisateur modifié avec succès.');
    }

    public function supprimerUtilisateur($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        $utilisateur->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }

    public function tauxCandidaturesParOffre()
    {
        $offres = \App\Models\Offre::withCount('candidatures')->get();

        $labels = $offres->pluck('titre');
        $data = $offres->pluck('candidatures_count');

        return view('admin.stats.taux_candidatures', compact('offres', 'labels', 'data'));
    }





    public function statistiques()
    {
        $nbOffres = \App\Models\Offre::count();
        $nbCandidatures = \App\Models\Candidature::count();
        $nbStagesValidés = \App\Models\Candidature::where('statut', 'valider')->count();

        // Calcul du nombre d'étudiants insérés professionnellement
        $nbInsertion = \App\Models\Utilisateur::where('insertion_professionnelle', true)->count();

        // Total d'étudiants (tu peux aussi filtrer par role = etudiant)
        $nbEtudiants = \App\Models\Utilisateur::where('role', 'etudiant')->count();

        // Calcul du pourcentage
        $tauxInsertion = $nbEtudiants > 0 ? round(($nbInsertion / $nbEtudiants) * 100) : 0;

        return view('admin.stats.globales', compact(
            'nbOffres', 'nbCandidatures', 'nbStagesValidés', 'tauxInsertion'
        ));
    }



private function calculerTauxInsertion()
{
    $nbTotal = \App\Models\Candidature::count();
    $nbValides = \App\Models\Candidature::where('statut', 'valide')->count();

    if ($nbTotal === 0) return 0;

    return round(($nbValides / $nbTotal) * 100, 2);
}

}








