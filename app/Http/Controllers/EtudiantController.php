<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidature;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Offre;


class EtudiantController extends Controller
{
    // Affiche le profil étudiant
    public function profil()
    {
        return view('etudiant.profil');
    }

    // Affiche les candidatures envoyées
    public function candidatures()
{
    $candidatures = \App\Models\Candidature::with(['offre.entreprise'])
        ->where('etudiant_id', auth()->id())
        ->get();

    return view('etudiant.mes_candidatures', compact('candidatures'));
}



    // Formulaire pour soumettre un rapport
    public function formRapport()
    {
        return view('etudiant.rapport');
    }

    // Traiter l'envoi du rapport
    public function soumettreRapport(Request $request)
    {
        $request->validate([
            'rapport' => 'required|mimes:pdf|max:2048'
        ]);

        $path = $request->file('rapport')->store('rapports', 'public');

        return redirect()->back()->with('success', 'Rapport soumis avec succès.');
    }

    public function enregistrerRapport(Request $request)
{
    $request->validate([
        'enseignant_email' => 'required|email|exists:utilisateurs,email',
        'rapport' => 'required|mimes:pdf|max:2048',
    ]);

    $enseignant = \App\Models\Utilisateur::where('email', $request->enseignant_email)->first();

    $chemin = $request->file('rapport')->store('rapports', 'public');

    \App\Models\Rapport::create([
        'etudiant_id' => auth()->id(),
        'enseignant_id' => $enseignant->id,
        'enseignant_email' => $enseignant->email, // <-- AJOUT OBLIGATOIRE
        'fichier' => $chemin,
    ]);

    return back()->with('success', 'Rapport soumis avec succès.');
}

public function mesRapports()
{
    $rapports = \App\Models\Rapport::where('etudiant_id', auth()->id())
        ->with('enseignant')
        ->latest()
        ->get();

    return view('etudiant.mes_rapports', compact('rapports'));
}





   // Afficher le formulaire d'édition
public function editProfil()
{
    $etudiant = auth()->user(); // Récupère l'utilisateur connecté
    return view('etudiant.edit-profil', compact('etudiant'));
}

// Mettre à jour le profil
public function updateProfil(Request $request)
{
    $etudiant = auth()->user();

    $request->validate([
        'nom' => 'required|string',
        'prenom' => 'required|string',
        'email' => 'required|email|unique:utilisateurs,email,' . $etudiant->id,
        'niveau_etude' => 'nullable|string',
        'specialite' => 'nullable|string',
        'etablissement' => 'nullable|string',
    ]);

    $etudiant->update($request->all());

    return redirect()->route('etudiant.profil')->with('success', 'Profil mis à jour avec succès.');
}


public function supprimerCandidature($id)
{
    $candidature = Candidature::findOrFail($id);

    // On vérifie que la candidature appartient bien à l'étudiant connecté
    if ($candidature->etudiant_id != auth()->id()) {
        abort(403, 'Accès refusé');
    }

    $candidature->delete();

    return redirect()->route('etudiant.candidatures')->with('success', 'Candidature supprimée avec succès.');
}



public function updateMotDePasse(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
    ]);

    $user = auth()->user();

    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
    }

    $user->update([
        'password' => Hash::make($request->new_password),
    ]);

    return back()->with('success', 'Mot de passe mis à jour avec succès.');
}



public function trouverStage(Request $request)
{
    $specialites = Offre::select('specialite')->distinct()->pluck('specialite');
    $lieux = Offre::select('lieu')->distinct()->pluck('lieu');

    $offres = Offre::query()
        ->when($request->filled('specialite'), function ($query) use ($request) {
            $query->where('specialite', $request->specialite);
        })
        ->when($request->filled('lieu'), function ($query) use ($request) {
            $query->where('lieu', $request->lieu);
        })
        ->latest()
        ->get();

    return view('etudiant.trouver_stage', compact('offres', 'specialites', 'lieux'));
}



public function postuler(Request $request, $offreId)
{

    $request->validate([
        'lettre_motivation' => 'required|string',
        'cv' => 'required|mimes:pdf|max:2048'
    ]);

    // Vérifie que l'étudiant n’a pas déjà postulé à cette offre
    $exists = \App\Models\Candidature::where('etudiant_id', auth()->id())
                ->where('offre_id', $offreId)
                ->exists();

    if ($exists) {
        dd('Candidature existe déjà'); // ← TEST ici
        return back()->with('error', 'Vous avez déjà postulé à cette offre.');
    }

    try {
        // Enregistre le fichier dans storage/app/public/cv/
        $cvPath = $request->file('cv')->store('cv', 'public');

        // Crée la candidature
        $nouvelle = \App\Models\Candidature::create([
            'etudiant_id' => auth()->id(),
            'offre_id' => $offreId,
            'lettre_motivation' => $request->lettre_motivation,
            'cv' => $cvPath, // exemple : 'cv/moncv.pdf'
            'statut' => 'en attente'
        ]);



    } catch (\Exception $e) {
        return back()->with('error', 'Erreur : ' . $e->getMessage());
    }
}







}











