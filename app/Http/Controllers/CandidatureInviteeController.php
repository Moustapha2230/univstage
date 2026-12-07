<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use App\Notifications\Alerte;
use Illuminate\Http\Request;

/**
 * Candidature d'un visiteur sans compte : nom, WhatsApp, email facultatif, CV et lettre.
 *
 * Les identifiants des candidatures envoyées sont gardés dans un cookie chiffré du
 * navigateur : si le visiteur crée ensuite un compte étudiant depuis ce navigateur,
 * ses candidatures y sont rattachées automatiquement.
 */
class CandidatureInviteeController extends Controller
{
    public const COOKIE = 'candidatures_invite';
    private const DUREE_COOKIE = 60 * 24 * 90; // 90 jours, en minutes

    public function store(Request $request, $offreId)
    {
        $offre = Offre::visibles()->with('entreprise')->findOrFail($offreId);

        // Piège à robots : ce champ est caché, un humain le laisse vide.
        if ($request->filled('site_web')) {
            return redirect()->route('offres.show', $offre->id);
        }

        $donnees = $request->validate([
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'telephone' => ['required', self::REGLE_TELEPHONE[1]],
            'email' => 'nullable|email|max:255',
            'cv' => 'required|file|mimes:pdf|max:2048',
            'motivation' => 'required|string|max:5000',
        ]);

        $dejaEnvoyee = Candidature::where('offre_id', $offre->id)
            ->where('candidat_telephone', \App\Models\Utilisateur::normaliserTelephone($donnees['telephone']))
            ->exists();
        if ($dejaEnvoyee) {
            return back()->withInput()->with('error', __('Une candidature a déjà été envoyée pour cette offre avec ce numéro.'));
        }

        $candidature = Candidature::create([
            'candidat_prenom' => $donnees['prenom'],
            'candidat_nom' => $donnees['nom'],
            'candidat_email' => $donnees['email'] ?? null,
            'candidat_telephone' => $donnees['telephone'],
            'offre_id' => $offre->id,
            'lettre_motivation' => $donnees['motivation'],
            'cv' => $request->file('cv')->store('prive/cv', 'local'),
            'statut' => 'en attente',
        ]);

        $offre->entreprise?->notify(new Alerte(
            'Nouvelle candidature',
            ':nom a postulé à « :offre ».',
            route('entreprise.candidatures'),
            'person-plus',
            'primary',
            ['nom' => $candidature->candidat->name, 'offre' => $offre->titre]
        ));

        $ids = array_values(array_unique([...self::idsDuNavigateur($request), $candidature->id]));

        // Pour pré-remplir le formulaire d'inscription si le visiteur décide de créer un compte.
        session(['inscription_pre' => [
            'prenom' => $donnees['prenom'],
            'nom' => $donnees['nom'],
            'email' => $donnees['email'] ?? '',
            'telephone' => $donnees['telephone'],
        ]]);

        return redirect()->route('offres.show', $offre->id)
            ->with('candidature_envoyee', true)
            ->withCookie(cookie(self::COOKIE, json_encode($ids), self::DUREE_COOKIE));
    }

    /** Identifiants des candidatures envoyées sans compte depuis ce navigateur. */
    public static function idsDuNavigateur(Request $request): array
    {
        $ids = json_decode((string) $request->cookie(self::COOKIE), true);

        return is_array($ids) ? array_values(array_filter($ids, 'is_int')) : [];
    }
}
