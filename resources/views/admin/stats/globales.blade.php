@extends('admin.layout')

@section('titre', 'Statistiques')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Statistiques globales</h1>
        <p class="text-muted mb-0">Les indicateurs clés de la plateforme.</p>
    </div>
    <a href="{{ route('admin.stats.taux_candidatures') }}" class="btn btn-soft"><i class="bi bi-bar-chart me-1"></i>Candidatures par offre</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><x-stat icone="briefcase" :valeur="$nbOffres" libelle="Offres publiées" /></div>
    <div class="col-6 col-xl-3"><x-stat icone="send" :valeur="$nbCandidatures" libelle="Candidatures envoyées" couleur="info" /></div>
    <div class="col-6 col-xl-3"><x-stat icone="check2-circle" :valeur="$nbStagesValidés" libelle="Stages validés" couleur="success" /></div>
    <div class="col-6 col-xl-3"><x-stat icone="graph-up-arrow" :valeur="$tauxInsertion . ' %'" libelle="Taux d'insertion" couleur="warning" /></div>
</div>

<div class="surface p-4 p-md-5">
    <div class="row align-items-center g-4">
        <div class="col-md-7">
            <h5 class="mb-2">Taux d'insertion professionnelle</h5>
            <p class="text-muted mb-0">Part des étudiants inscrits dont au moins une candidature a été acceptée par une entreprise.</p>
        </div>
        <div class="col-md-5">
            <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Insertion</span><strong>{{ $tauxInsertion }} %</strong></div>
            <div class="progress" style="height: 12px; background: var(--us-surface-2)" role="progressbar" aria-label="Taux d'insertion" aria-valuenow="{{ $tauxInsertion }}" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar rounded-pill" style="width: {{ $tauxInsertion }}%; background: var(--us-primary)"></div>
            </div>
        </div>
    </div>
</div>
@endsection
