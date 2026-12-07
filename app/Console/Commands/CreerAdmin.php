<?php

namespace App\Console\Commands;

use App\Models\Utilisateur;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Crée (ou met à jour) un compte administrateur.
 * Le mot de passe est saisi de façon masquée : il n'apparaît ni à l'écran ni dans l'historique.
 *
 *   php artisan univstage:admin
 */
class CreerAdmin extends Command
{
    protected $signature = 'univstage:admin {--email= : Adresse email de l\'administrateur}';

    protected $description = 'Créer ou mettre à jour un compte administrateur';

    public function handle(): int
    {
        $this->info('Création du compte administrateur UnivStage');
        $this->newLine();

        $email = $this->option('email') ?: $this->ask('Adresse email');
        if (Validator::make(['email' => $email], ['email' => 'required|email'])->fails()) {
            $this->error('Adresse email invalide.');
            return self::FAILURE;
        }

        $existant = Utilisateur::where('email', $email)->first();
        if ($existant && $existant->role !== 'admin') {
            $this->error("Cette adresse est déjà utilisée par un compte « {$existant->role} ».");
            return self::FAILURE;
        }

        $prenom = $this->ask('Prénom', $existant?->prenom);
        $nom = $this->ask('Nom', $existant?->nom);
        if (blank($prenom) || blank($nom)) {
            $this->error('Le prénom et le nom sont obligatoires.');
            return self::FAILURE;
        }

        $mdp = $this->secret('Mot de passe (10 caractères minimum, rien ne s\'affiche pendant la saisie)');
        if (mb_strlen((string) $mdp) < 10) {
            $this->error('Mot de passe trop court (10 caractères minimum).');
            return self::FAILURE;
        }
        if ($mdp !== $this->secret('Confirmez le mot de passe')) {
            $this->error('Les deux mots de passe ne correspondent pas.');
            return self::FAILURE;
        }

        $admin = $existant ?? new Utilisateur(['email' => $email]);
        $admin->prenom = $prenom;
        $admin->nom = $nom;
        $admin->role = 'admin';
        $admin->password = Hash::make($mdp);
        $admin->save();

        $this->newLine();
        $this->info(($existant ? 'Compte administrateur mis à jour' : 'Compte administrateur créé') . " : {$email}");
        $this->line('Connexion : /admin/login');

        return self::SUCCESS;
    }
}
