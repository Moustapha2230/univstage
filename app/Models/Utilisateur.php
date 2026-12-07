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
        'niveau_etude', 'specialite',
        'domaine_travail', 'adresse', 'telephone',
    ];

    protected $hidden = ['password'];

    protected $casts = ['valide_at' => 'datetime'];

    /** Une entreprise doit être validée par l'administrateur avant de publier ou d'apparaître sur le site. */
    public function getEnAttenteDeValidationAttribute(): bool
    {
        return $this->role === 'entreprise' && $this->valide_at === null;
    }

    /** Entreprises visibles publiquement (validées par l'administrateur). */
    public function scopeEntreprisesValidees($query)
    {
        return $query->where('role', 'entreprise')->whereNotNull('valide_at');
    }

    /** Ramène un numéro mauritanien à 8 chiffres (sans +222, 00222 ni espaces), ou null. */
    public static function normaliserTelephone($valeur): ?string
    {
        $chiffres = preg_replace('/\D/', '', (string) $valeur);
        $chiffres = preg_replace('/^(00)?222(?=\d{8}$)/', '', $chiffres);
        return $chiffres !== '' ? $chiffres : null;
    }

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

    /** Le numéro est toujours enregistré sur 8 chiffres (sans +222, 00222 ni espaces). */
    public function setTelephoneAttribute($valeur): void
    {
        $this->attributes['telephone'] = self::normaliserTelephone($valeur);
    }

    /** Numéro au format international sans espaces (ex : 22234123456), ou null. */
    public function getTelephoneInternationalAttribute(): ?string
    {
        $chiffres = preg_replace('/\D/', '', (string) $this->telephone);
        if ($chiffres === '') {
            return null;
        }
        return strlen($chiffres) === 8 ? '222' . $chiffres : $chiffres;
    }

    /** Lien WhatsApp avec un message pré-rempli. */
    public function whatsappUrl(string $message = ''): ?string
    {
        $numero = $this->telephone_international;
        return $numero ? 'https://wa.me/' . $numero . ($message !== '' ? '?text=' . rawurlencode($message) : '') : null;
    }

    /** Affichage lisible : +222 34 12 34 56 */
    public function getTelephoneAfficheAttribute(): ?string
    {
        $numero = $this->telephone_international;
        if (!$numero) {
            return null;
        }
        $local = str_starts_with($numero, '222') ? substr($numero, 3) : $numero;
        return '+222 ' . trim(chunk_split($local, 2, ' '));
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
