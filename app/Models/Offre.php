<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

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

    public const SPECIALITES = [
        'Informatique', 'Communication', 'Marketing', 'Finance',
        'Ressources Humaines', 'Logistique', 'Design', 'Droit',
        'Génie Civil', 'Électronique', 'IA & Data Science',
    ];

    /** Principales villes de Mauritanie, proposées dans les formulaires. */
    public const VILLES = [
        'Nouakchott', 'Nouadhibou', 'Rosso', 'Kiffa', 'Zouérate', 'Kaédi',
        'Atar', 'Sélibaby', 'Néma', 'Aleg', 'Akjoujt', 'Tidjikja', 'Ayoun el-Atrouss', 'Boutilimit',
    ];

    public const DUREES = [
        'courte' => 'Moins de 2 mois',
        'moyenne' => '2 à 4 mois',
        'longue' => 'Plus de 4 mois',
    ];

    public function entreprise()
    {
        return $this->belongsTo(Utilisateur::class, 'entreprise_id');
    }

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }

    public function favorisPar()
    {
        return $this->belongsToMany(Utilisateur::class, 'favoris', 'offre_id', 'etudiant_id');
    }

    /** Offres visibles publiquement : celles des entreprises validées par l'administrateur. */
    public function scopeVisibles(Builder $query): Builder
    {
        return $query->whereHas('entreprise', fn ($e) => $e->whereNotNull('valide_at'));
    }

    /** Durée du stage en mois (arrondie, minimum 1). */
    public function getDureeMoisAttribute(): int
    {
        if (!$this->date_debut || !$this->date_fin) {
            return 0;
        }
        $jours = Carbon::parse($this->date_debut)->diffInDays(Carbon::parse($this->date_fin));
        return max(1, (int) round($jours / 30));
    }

    public function getEstNouvelleAttribute(): bool
    {
        return $this->created_at && $this->created_at->gt(now()->subDays(7));
    }

    /** Recherche et filtres partagés par la page publique et l'espace étudiant. */
    public function scopeFiltrer(Builder $query, Request $request): Builder
    {
        return $query
            ->when($request->filled('q'), function ($q) use ($request) {
                $mot = '%' . $request->q . '%';
                $q->where(function ($q) use ($mot) {
                    $q->where('titre', 'like', $mot)
                        ->orWhere('description', 'like', $mot)
                        ->orWhere('specialite', 'like', $mot)
                        ->orWhereHas('entreprise', fn ($e) => $e->where('nom', 'like', $mot));
                });
            })
            ->when($request->filled('specialite'), fn ($q) => $q->where('specialite', $request->specialite))
            ->when($request->filled('lieu'), fn ($q) => $q->where('lieu', $request->lieu))
            ->when($request->filled('duree'), function ($q) use ($request) {
                // Durée calculée en PHP pour rester compatible MySQL et SQLite.
                $offres = Offre::select('id', 'date_debut', 'date_fin')->get()
                    ->filter(function ($o) use ($request) {
                        $m = $o->duree_mois;
                        return match ($request->duree) {
                            'courte' => $m < 2,
                            'moyenne' => $m >= 2 && $m <= 4,
                            'longue' => $m > 4,
                            default => true,
                        };
                    })->pluck('id');
                $q->whereIn('id', $offres);
            })
            ->when($request->filled('entreprise'), fn ($q) => $q->where('entreprise_id', $request->entreprise))
            ->when($request->tri === 'debut', fn ($q) => $q->orderBy('date_debut'),
                fn ($q) => $q->latest());
    }
}
