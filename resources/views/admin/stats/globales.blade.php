@extends('admin.layout')

@section('content')
<div class="container-fluid py-4">
    <h2 class="fw-bold mb-4">Statistiques globales</h2>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6 class="text-muted">Offres publiées</h6>
                    <h3>{{ $nbOffres }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6 class="text-muted">Candidatures envoyées</h6>
                    <h3>{{ $nbCandidatures }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6 class="text-muted">Stages validés</h6>
                    <h3>{{ $nbStagesValidés }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6 class="text-muted">Taux d'insertion</h6>
                    <h3>{{ $tauxInsertion }}%</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6 offset-md-3">
            <a href="{{ route('admin.stats.taux_candidatures') }}" class="text-decoration-none">
                <div class="card bg-info text-white text-center shadow">
                    <div class="card-body">
                        <h5 class="card-title">📊 Voir le taux de candidatures par offre</h5>
                        <p class="card-text">Cliquez ici pour consulter le détail du taux de candidatures par offre.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection



