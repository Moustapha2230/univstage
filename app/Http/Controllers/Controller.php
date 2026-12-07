<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /** Règle de validation commune pour la photo de profil / le logo. */
    protected const REGLE_PHOTO = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';

    /** Numéro mauritanien : 8 chiffres commençant par 2, 3 ou 4, avec ou sans +222. */
    public const REGLE_TELEPHONE = ['nullable', 'regex:/^(?:(?:\+|00)?222)?[\s.-]*[234](?:[\s.-]*\d){7}$/'];

    /** Enregistre (ou supprime) la photo de profil envoyée dans le formulaire. */
    protected function enregistrerPhoto(Request $request, Utilisateur $utilisateur): void
    {
        if ($request->boolean('supprimer_photo') || $request->hasFile('photo')) {
            if ($utilisateur->photo) {
                Storage::disk('public')->delete($utilisateur->photo);
            }
            $utilisateur->photo = null;
        }

        if ($request->hasFile('photo')) {
            $utilisateur->photo = $request->file('photo')->store('photos', 'public');
        }

        $utilisateur->save();
    }

    /** Supprime un fichier privé ou public s'il existe. */
    protected function supprimerFichier(?string $chemin): void
    {
        if (!$chemin) {
            return;
        }
        foreach (['local', 'public'] as $disque) {
            Storage::disk($disque)->delete($chemin);
        }
    }
}
