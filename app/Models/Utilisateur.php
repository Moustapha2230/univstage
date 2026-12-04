<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'email', 'password', 'role',
        'niveau_etude', 'specialite', 'etablissement',
        'domaine_travail', 'adresse',
    ];

    protected $hidden = ['password'];
}

