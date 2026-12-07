<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidature;
use App\Models\Offre;
use Illuminate\Support\Facades\Auth;
use App\Notifications\Alerte;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CandidatureController extends Controller
{
    // Afficher la page de postulation (si utilisée)

    // Enregistrer la candidature
    public function store(Request $request)
    {
        $etudiant = Auth::user();
        // Le CV enregistré dans le profil peut remplacer l'envoi d'un fichier.
        $cvDuProfil = $request->boolean('utiliser_cv_profil') && $etudiant->cv && !$request->hasFile('cv');

        $request->validate([
            'offre_id' => 'required|exists:offres,id',
            'cv' => ($cvDuProfil ? 'nullable' : 'required') . '|file|mimes:pdf|max:2048',
            'motivation' => 'required|string',
        ]);
        abort_unless(Offre::visibles()->whereKey($request->offre_id)->exists(), 404);

        $dejaPostule = Candidature::where('etudiant_id', Auth::id())
            ->where('offre_id', $request->offre_id)
            ->exists();

        if ($dejaPostule) {
            return back()->with('error', __('Vous avez déjà postulé à cette offre.'));
        }

        $candidature = new Candidature();
        $candidature->etudiant_id = Auth::id();
        $candidature->offre_id = $request->offre_id;
        $candidature->lettre_motivation = $request->motivation;
        if ($cvDuProfil) {
            // Copie : la candidature garde son CV même si l'étudiant change celui de son profil.
            $source = Storage::disk('local')->exists($etudiant->cv) ? 'local' : 'public';
            $copie = 'prive/cv/' . Str::random(40) . '.pdf';
            Storage::disk('local')->put($copie, Storage::disk($source)->get($etudiant->cv));
            $candidature->cv = $copie;
        } else {
            $candidature->cv = $request->file('cv')->store('prive/cv', 'local');
        }
        $candidature->statut = 'en attente';

        $candidature->save();

        $offre = Offre::with('entreprise')->find($request->offre_id);
        $offre->entreprise?->notify(new Alerte(
            'Nouvelle candidature',
            ':nom a postulé à « :offre ».',
            route('entreprise.candidatures'),
            'person-plus',
            'primary',
            ['nom' => Auth::user()->name, 'offre' => $offre->titre]
        ));

        return redirect()->route('etudiant.candidatures')->with('success', __('Votre candidature a été envoyée.'));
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



