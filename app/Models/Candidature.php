<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'candidat_prenom',
        'candidat_nom',
        'candidat_email',
        'candidat_telephone',
        'offre_id',
        'lettre_motivation',
        'cv',
        'statut',
    ];

    public function offre()
    {
        return $this->belongsTo(Offre::class, 'offre_id');
    }

    public function etudiant()
    {
        return $this->belongsTo(Utilisateur::class, 'etudiant_id');
    }

    public function setCandidatTelephoneAttribute($valeur): void
    {
        $this->attributes['candidat_telephone'] = Utilisateur::normaliserTelephone($valeur);
    }

    /** Candidature envoyée par un visiteur sans compte. */
    public function getSansCompteAttribute(): bool
    {
        return $this->etudiant_id === null;
    }

    /**
     * Le candidat sous forme d'utilisateur : le compte étudiant s'il existe, sinon un
     * utilisateur « virtuel » (non enregistré) construit à partir des coordonnées saisies.
     * Les vues peuvent ainsi utiliser ->name, ->email, ->whatsappUrl()… dans les deux cas.
     */
    public function getCandidatAttribute(): ?Utilisateur
    {
        if ($this->etudiant) {
            return $this->etudiant;
        }
        if (!$this->sans_compte) {
            return null; // compte étudiant supprimé
        }

        $candidat = new Utilisateur([
            'prenom' => $this->candidat_prenom,
            'nom' => $this->candidat_nom,
            'email' => $this->candidat_email,
            'telephone' => $this->candidat_telephone,
            'role' => 'etudiant',
        ]);
        $candidat->id = $this->id; // pour varier la couleur de l'avatar

        return $candidat;
    }
}
