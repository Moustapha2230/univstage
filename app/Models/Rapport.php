<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    use HasFactory;

    protected $fillable = ['etudiant_id', 'enseignant_id', 'enseignant_email', 'fichier', 'note', 'commentaire'];


public function etudiant() {
    return $this->belongsTo(Utilisateur::class, 'etudiant_id');
}

public function enseignant() {
    return $this->belongsTo(Utilisateur::class, 'enseignant_id');
}

}

