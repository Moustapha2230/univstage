<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offre;
use App\Models\Candidature;
use Illuminate\Support\Facades\Auth;
use App\Notifications\Alerte;

class EntrepriseController extends Controller
{
    // Afficher toutes les offres de l'entreprise connectée
    public function index()
    {
        $offres = Offre::where('entreprise_id', Auth::id())->withCount('candidatures')->latest()->get();
        $ids = $offres->pluck('id');
        $stats = [
            'offres' => $offres->count(),
            'candidatures' => $offres->sum('candidatures_count'),
            'en_attente' => Candidature::whereIn('offre_id', $ids)->where('statut', 'en attente')->count(),
            'acceptees' => Candidature::whereIn('offre_id', $ids)->where('statut', 'valider')->count(),
        ];

        return view('entreprise.offres.index', compact('offres', 'stats'));
    }

    /** Une entreprise pas encore validée par l'administrateur ne peut pas publier. */
    private function refuserSiEnAttente()
    {
        return auth()->user()->en_attente_de_validation
            ? redirect()->route('entreprise.offres.index')->with('error', __('Votre compte est en attente de validation : vous pourrez publier des offres dès qu\'il sera validé.'))
            : null;
    }

    // Afficher le formulaire de création d'une offre
    public function create()
    {
        if ($refus = $this->refuserSiEnAttente()) {
            return $refus;
        }
        $specialites = Offre::SPECIALITES;

        return view('entreprise.offres.create', compact('specialites'));
    }

    // Enregistrer une nouvelle offre
    public function store(Request $request)
    {
        if ($refus = $this->refuserSiEnAttente()) {
            return $refus;
        }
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

        return redirect()->route('entreprise.offres.index')->with('success', __('Offre créée avec succès.'));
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


        return redirect()->route('entreprise.offres.index')->with('success', __('Offre mise à jour avec succès.'));
    }

    // Supprimer une offre
    public function destroy($id)
    {
        $offre = Offre::findOrFail($id);

        if ($offre->entreprise_id !== auth()->id()) {
            abort(403);
        }

        $offre->delete();

        return redirect()->route('entreprise.offres.index')->with('success', __('Offre supprimée avec succès.'));
    }

    // Voir toutes les candidatures reçues pour toutes les offres de l'entreprise
    public function candidatures(Request $request)
    {
        $entrepriseId = auth()->id();
        $base = Candidature::whereHas('offre', fn ($q) => $q->where('entreprise_id', $entrepriseId));

        $compteurs = (clone $base)->selectRaw('statut, count(*) as total')->groupBy('statut')->pluck('total', 'statut');

        $candidatures = (clone $base)->with(['etudiant', 'offre'])
            ->when($request->filled('statut'), fn ($q) => $q->where('statut', $request->statut))
            ->latest()
            ->get();

        return view('entreprise.offres.candidatures_globales', compact('candidatures', 'compteurs'));
    }

    public function candidaturesRecues($offreId)
    {
        $offre = Offre::where('id', $offreId)->where('entreprise_id', Auth::id())->firstOrFail();
        $candidatures = Candidature::with(['etudiant', 'offre'])->where('offre_id', $offre->id)->latest()->get();

        return view('entreprise.offres.candidatures', compact('offre', 'candidatures'));
    }

    // Action sur une candidature
public function actionCandidature(Request $request, $id)
{
    $candidature = Candidature::with('offre')->findOrFail($id);

    if ($candidature->offre?->entreprise_id !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'action' => 'required|in:valider,refuser,entretien'
    ]);

    $candidature->statut = $request->action;
    $candidature->save();

    $notifications = [
        'valider' => ['Candidature acceptée 🎉', 'check-circle', 'success'],
        'refuser' => ['Candidature refusée', 'x-circle', 'danger'],
        'entretien' => ['Entretien demandé', 'calendar-event', 'warning'],
    ];
    [$titre, $icone, $couleur] = $notifications[$request->action];

    $candidature->etudiant?->notify(new Alerte(
        $titre,
        ':nom a mis à jour votre candidature pour « :offre ».',
        route('etudiant.candidatures'),
        $icone,
        $couleur,
        ['nom' => auth()->user()->nom_affiche, 'offre' => $candidature->offre->titre]
    ));

    if ($candidature->sans_compte) {
        return back()->with('success', __('Statut mis à jour. Ce candidat n\'a pas de compte : prévenez-le par WhatsApp ou par email.'));
    }

    return back()->with('success', __('Statut mis à jour avec succès.'));
}


    // Voir le profil de l'entreprise
    public function profil()
    {
        $entreprise = auth()->user();
        $offres = $entreprise->offres()->withCount('candidatures')->latest()->get();

        return view('entreprise.profile', compact('entreprise', 'offres'));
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
            'email' => 'required|email|unique:utilisateurs,email,' . auth()->id(),
            'domaine_travail' => 'nullable|string',
            'adresse' => 'nullable|string',
            'telephone' => self::REGLE_TELEPHONE,
            'photo' => self::REGLE_PHOTO,
        ]);

        $entreprise = auth()->user();
        $entreprise->update($request->only('nom', 'prenom', 'email', 'domaine_travail', 'adresse', 'telephone'));
        $this->enregistrerPhoto($request, $entreprise);

        return redirect()->route('entreprise.profil')->with('success', __('Profil mis à jour avec succès.'));
    }
}


