<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    protected $fillable = [
        'entreprise_id',
        'titre',
        'specialite',
        'description',
        'lieu',
        'date_debut',
        'date_fin',
    ];

    public function entreprise()
    {
        return $this->belongsTo(Utilisateur::class, 'entreprise_id');
    }

    public function candidatures()
{
    return $this->hasMany(Candidature::class);
}

}


