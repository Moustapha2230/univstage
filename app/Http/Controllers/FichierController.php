<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Rapport;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Storage;

/**
 * Sert les fichiers privés (CV, rapports) uniquement aux personnes autorisées.
 * Les nouveaux fichiers sont stockés hors du dossier public (disque « local »),
 * les anciens fichiers du disque « public » restent lisibles.
 */
class FichierController extends Controller
{
    public function cvCandidature($id)
    {
        $candidature = Candidature::with('offre')->findOrFail($id);
        $moi = auth()->user();

        $autorise = $moi->role === 'admin'
            || $candidature->etudiant_id === $moi->id
            || $candidature->offre?->entreprise_id === $moi->id;

        abort_unless($autorise, 403);

        return $this->servir($candidature->cv, 'CV');
    }

    public function cvProfil($id)
    {
        $etudiant = Utilisateur::where('role', 'etudiant')->findOrFail($id);
        $moi = auth()->user();

        $autorise = $moi->role === 'admin'
            || $moi->id === $etudiant->id
            || ($moi->role === 'entreprise' && Candidature::where('etudiant_id', $etudiant->id)
                ->whereHas('offre', fn ($q) => $q->where('entreprise_id', $moi->id))->exists());

        abort_unless($autorise, 403);

        return $this->servir($etudiant->cv, 'CV');
    }

    public function rapport($id)
    {
        $rapport = Rapport::findOrFail($id);
        $moi = auth()->user();

        $autorise = $moi->role === 'admin'
            || $rapport->etudiant_id === $moi->id
            || ($moi->role === 'enseignant' && $rapport->enseignant_email === $moi->email);

        abort_unless($autorise, 403);

        return $this->servir($rapport->fichier, 'Rapport');
    }

    private function servir(?string $chemin, string $nom)
    {
        abort_if(blank($chemin), 404);

        foreach (['local', 'public'] as $disque) {
            if (Storage::disk($disque)->exists($chemin)) {
                return response()->file(Storage::disk($disque)->path($chemin), [
                    'Content-Disposition' => 'inline; filename="' . $nom . '.pdf"',
                ]);
            }
        }

        abort(404, 'Fichier introuvable.');
    }
}
