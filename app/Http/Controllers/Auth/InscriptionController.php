<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\CandidatureInviteeController;
use App\Models\Candidature;
use App\Notifications\Alerte;

class InscriptionController extends Controller
{
    public function showForm()
    {
        // Coordonnées saisies lors d'une candidature sans compte, pour pré-remplir le formulaire.
        $pre = session('inscription_pre', []);

        return view('auth.register', compact('pre'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:utilisateurs',
            'password' => 'required|string|confirmed',
            'role' => 'required|in:etudiant,entreprise',
            'niveau_etude' => 'nullable|string',
            'specialite' => 'nullable|string',
            'domaine_travail' => 'nullable|string',
            'adresse' => 'nullable|string',
            'telephone' => self::REGLE_TELEPHONE,
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = Utilisateur::create($data);
        // Les étudiants sont actifs tout de suite ; une entreprise attend la validation de l'administrateur.
        if ($user->role === 'etudiant') {
            $user->forceFill(['valide_at' => now()])->save();
        }

        auth()->login($user);
        session()->forget('inscription_pre');

        if ($user->role === 'entreprise') {
            Utilisateur::where('role', 'admin')->get()->each->notify(new Alerte(
                'Entreprise à valider',
                ':nom vient de s\'inscrire et attend votre validation.',
                route('admin.utilisateur.voir', $user->id),
                'buildings',
                'warning',
                ['nom' => $user->nom_affiche]
            ));

            return redirect()->route('entreprise.offres.index')
                ->with('status', __('Compte créé. Il sera activé dès que l\'administrateur l\'aura validé.'));
        }

        // Rattache les candidatures envoyées sans compte depuis ce navigateur.
        $rattachees = Candidature::whereIn('id', CandidatureInviteeController::idsDuNavigateur($request))
            ->whereNull('etudiant_id')
            ->update(['etudiant_id' => $user->id]);
        cookie()->queue(cookie()->forget(CandidatureInviteeController::COOKIE));

        if ($rattachees > 0) {
            return redirect()->route('etudiant.candidatures')
                ->with('success', trans_choice(':count candidature envoyée sans compte a été ajoutée à votre espace.|:count candidatures envoyées sans compte ont été ajoutées à votre espace.', $rattachees));
        }

        return redirect()->route('etudiant.profil');

    }
}
