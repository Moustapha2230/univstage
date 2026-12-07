@props(['statut'])
@php
    [$libelle, $couleur] = match (strtolower((string) $statut)) {
        'valider', 'validée', 'valide' => ['Acceptée', 'success'],
        'refuser', 'refusée' => ['Refusée', 'danger'],
        'entretien' => ['Entretien', 'info'],
        default => ['En attente', 'warning'],
    };
@endphp
<span {{ $attributes->merge(['class' => "status bg-soft-$couleur"]) }}>{{ __($libelle) }}</span>
