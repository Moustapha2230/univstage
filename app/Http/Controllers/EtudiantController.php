<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidature;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Offre;
use App\Notifications\Alerte;


class EtudiantController extends Controller
{
    // Affiche le profil étudiant
    public function profil()
    {
        return $this->monProfil();
    }

    public function monProfil()
    {
        $etudiant = auth()->user();
        $stats = [
            'candidatures' => $etudiant->candidatures()->count(),
            'acceptees' => $etudiant->candidatures()->where('statut', 'valider')->count(),
            'favoris' => $etudiant->favoris()->count(),
            'rapports' => \App\Models\Rapport::where('etudiant_id', $etudiant->id)->count(),
        ];

        return view('etudiant.profil', compact('etudiant', 'stats'));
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

    public function enregistrerRapport(Request $request)
{
    $request->validate([
        'enseignant_email' => ['required', 'email', \Illuminate\Validation\Rule::exists('utilisateurs', 'email')->where('role', 'enseignant')],
        'rapport' => 'required|mimes:pdf|max:2048',
    ]);

    $enseignant = \App\Models\Utilisateur::where('email', $request->enseignant_email)->first();

    $chemin = $request->file('rapport')->store('prive/rapports', 'local');

    \App\Models\Rapport::create([
        'etudiant_id' => auth()->id(),
        'enseignant_id' => $enseignant->id,
        'enseignant_email' => $enseignant->email, // <-- AJOUT OBLIGATOIRE
        'fichier' => $chemin,
    ]);

    $enseignant->notify(new Alerte(
        'Nouveau rapport à corriger',
        auth()->user()->name . ' vous a envoyé son rapport de stage.',
        route('enseignant.rapports.index'),
        'file-earmark-text',
        'info'
    ));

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
        'photo' => self::REGLE_PHOTO,
        'cv' => 'nullable|file|mimes:pdf|max:2048',
    ]);

    if ($request->hasFile('cv')) {
        $this->supprimerFichier($etudiant->cv);
        $etudiant->cv = $request->file('cv')->store('prive/cv', 'local');
    }
    $this->enregistrerPhoto($request, $etudiant);

    $etudiant->update($request->only('nom', 'prenom', 'email', 'niveau_etude', 'specialite', 'etablissement'));

    return redirect()->route('etudiant.profil')->with('success', 'Profil mis à jour avec succès.');
}


public function supprimerCandidature($id)
{
    $candidature = Candidature::findOrFail($id);

    // On vérifie que la candidature appartient bien à l'étudiant connecté
    if ($candidature->etudiant_id != auth()->id()) {
        abort(403, 'Accès refusé');
    }

    if ($candidature->statut === 'valider') {
        return back()->with('error', 'Une candidature acceptée ne peut plus être retirée.');
    }

    $this->supprimerFichier($candidature->cv);
    $candidature->delete();

    return redirect()->route('etudiant.candidatures')->with('success', 'Candidature retirée.');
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
    $specialites = Offre::whereNotNull('specialite')->distinct()->orderBy('specialite')->pluck('specialite');
    $lieux = Offre::select('lieu')->distinct()->orderBy('lieu')->pluck('lieu');

    $offres = Offre::with('entreprise')
        ->withCount('candidatures')
        ->filtrer($request)
        ->paginate(9)
        ->withQueryString();

    auth()->user()->load('favoris');
    $postulees = \App\Models\Candidature::where('etudiant_id', auth()->id())->pluck('offre_id');

    return view('etudiant.trouver_stage', compact('offres', 'specialites', 'lieux', 'postulees'));
}










}











