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
    $stagesValidés = Candidature::where('statut', 'valider')->count();
    $parStatut = Candidature::selectRaw('statut, count(*) as total')->groupBy('statut')->pluck('total', 'statut');
    $parRole = Utilisateur::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');
    $dernieresOffres = Offre::with('entreprise')->withCount('candidatures')->latest()->take(5)->get();
    $tauxInsertion = Utilisateur::where('insertion_professionnelle', true)->count();

    return view('admin.dashboard', compact(
        'usersCount',
        'offresCount',
        'candidaturesCount',
        'candidaturesParOffre',
        'stagesValidés',
        'tauxInsertion',
        'parStatut',
        'parRole',
        'dernieresOffres'
    ));
}


    public function listeUtilisateurs(Request $request)
    {
        $compteurs = Utilisateur::where('role', '!=', 'admin')
            ->selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');

        $utilisateurs = $this->requeteUtilisateurs($request)->latest()->paginate(20)->withQueryString();

        return view('admin.utilisateurs.index', compact('utilisateurs', 'compteurs'));
    }

    public function voirUtilisateur($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $offres = $utilisateur->role === 'entreprise'
            ? $utilisateur->offres()->withCount('candidatures')->latest()->get() : collect();
        $candidatures = $utilisateur->role === 'etudiant'
            ? $utilisateur->candidatures()->with('offre.entreprise')->latest()->get() : collect();
        $rapports = match ($utilisateur->role) {
            'etudiant' => \App\Models\Rapport::where('etudiant_id', $utilisateur->id)->latest()->get(),
            'enseignant' => \App\Models\Rapport::with('etudiant')->where('enseignant_email', $utilisateur->email)->latest()->get(),
            default => collect(),
        };

        return view('admin.utilisateurs.show', compact('utilisateur', 'offres', 'candidatures', 'rapports'));
    }

    public function exportUtilisateurs(Request $request)
    {
        $lignes = $this->requeteUtilisateurs($request)->orderBy('role')->orderBy('nom')->get()
            ->map(fn ($u) => [$u->id, $u->nom, $u->prenom, $u->email, $u->role,
                $u->specialite ?? $u->domaine_travail, $u->etablissement ?? $u->adresse, $u->created_at?->format('d/m/Y')]);

        return $this->csv('utilisateurs', ['ID', 'Nom', 'Prénom', 'Email', 'Rôle', 'Spécialité / domaine', 'Établissement / adresse', 'Inscription'], $lignes);
    }

    private function requeteUtilisateurs(Request $request)
    {
        return Utilisateur::where('role', '!=', 'admin')
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->when($request->filled('q'), function ($q) use ($request) {
                $mot = '%' . $request->q . '%';
                $q->where(fn ($q) => $q->where('nom', 'like', $mot)->orWhere('prenom', 'like', $mot)->orWhere('email', 'like', $mot));
            });
    }

    public function listeOffres(Request $request)
    {
        $offres = Offre::with('entreprise')->withCount('candidatures')
            ->filtrer($request)
            ->paginate(20)
            ->withQueryString();
        $specialites = Offre::whereNotNull('specialite')->distinct()->orderBy('specialite')->pluck('specialite');

        return view('admin.offres.index', compact('offres', 'specialites'));
    }

    public function editOffre($id)
    {
        $offre = Offre::with('entreprise')->findOrFail($id);

        return view('admin.offres.edit', compact('offre'));
    }

    public function updateOffre(Request $request, $id)
    {
        $offre = Offre::findOrFail($id);
        $donnees = $request->validate([
            'titre' => 'required|string|max:255',
            'specialite' => 'required|string',
            'description' => 'required|string',
            'lieu' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);
        $offre->update($donnees);

        return redirect()->route('admin.offres')->with('success', 'Offre mise à jour.');
    }

    public function supprimerOffre($id)
    {
        Offre::findOrFail($id)->delete();

        return redirect()->route('admin.offres')->with('success', 'Offre supprimée.');
    }

    public function exportOffres(Request $request)
    {
        $lignes = Offre::with('entreprise')->withCount('candidatures')->filtrer($request)->get()
            ->map(fn ($o) => [$o->id, $o->titre, $o->entreprise?->nom_affiche, $o->specialite, $o->lieu,
                \Carbon\Carbon::parse($o->date_debut)->format('d/m/Y'), \Carbon\Carbon::parse($o->date_fin)->format('d/m/Y'),
                $o->candidatures_count, $o->created_at?->format('d/m/Y')]);

        return $this->csv('offres', ['ID', 'Titre', 'Entreprise', 'Spécialité', 'Lieu', 'Début', 'Fin', 'Candidatures', 'Publiée le'], $lignes);
    }

    /** Export CSV lisible directement par Excel (UTF-8 avec BOM, séparateur « ; »). */
    private function csv(string $nom, array $entetes, $lignes)
    {
        return response()->streamDownload(function () use ($entetes, $lignes) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, $entetes, ';', '"', '');
            foreach ($lignes as $ligne) {
                fputcsv($f, $ligne, ';', '"', '');
            }
            fclose($f);
        }, $nom . '-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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
        if ($utilisateur->role === 'admin') {
            return back()->with('error', 'Un compte administrateur ne peut pas être supprimé ici.');
        }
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








