<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom', 'prenom', 'email', 'password', 'role',
        'niveau_etude', 'specialite', 'etablissement',
        'domaine_travail', 'adresse',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'insertion_professionnelle' => 'boolean',
    ];

    /** Nom affiché : « Prénom Nom » (les vues utilisaient déjà $user->name). */
    public function getNameAttribute(): string
    {
        return trim(($this->prenom ?? '') . ' ' . ($this->nom ?? ''));
    }

    /** Pour une entreprise, le nom de la société est stocké dans « nom ». */
    public function getNomAfficheAttribute(): string
    {
        return $this->role === 'entreprise' ? ($this->nom ?: $this->name) : $this->name;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    public function getInitialesAttribute(): string
    {
        $mots = preg_split('/\s+/', trim($this->nom_affiche)) ?: [];
        $init = '';
        foreach (array_slice($mots, 0, 2) as $mot) {
            $init .= mb_strtoupper(mb_substr($mot, 0, 1));
        }
        return $init ?: 'U';
    }

    public function offres()
    {
        return $this->hasMany(Offre::class, 'entreprise_id');
    }

    public function candidatures()
    {
        return $this->hasMany(Candidature::class, 'etudiant_id');
    }

    public function favoris()
    {
        return $this->belongsToMany(Offre::class, 'favoris', 'etudiant_id', 'offre_id')->withTimestamps();
    }

    public function aEnFavori(Offre $offre): bool
    {
        return $this->favoris->contains('id', $offre->id);
    }
}
