@extends('admin.layout')

@section('titre', 'Tableau de bord')

@section('content')
@php
    $statuts = [
        'en attente' => ['En attente', 'warning', 'hourglass-split'],
        'entretien' => ['Entretien', 'info', 'calendar-event'],
        'valider' => ['Acceptées', 'success', 'check2-circle'],
        'refuser' => ['Refusées', 'danger', 'x-circle'],
    ];
    $roles = ['etudiant' => 'Étudiants', 'entreprise' => 'Entreprises', 'admin' => 'Administrateurs'];
    $maxRole = max(1, $parRole->max() ?? 1);
    $totalCand = max(1, $candidaturesCount);
@endphp

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Bonjour 👋</h1>
        <p class="text-muted mb-0">Vue d'ensemble de l'activité de la plateforme.</p>
    </div>
    <a href="{{ route('admin.utilisateur.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Ajouter un utilisateur</a>
</div>

@if ($entreprisesEnAttente->isNotEmpty())
    <div class="surface p-4 mb-4" style="border-color: var(--bs-warning)">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="icon-box sm bg-soft-warning"><i class="bi bi-hourglass-split"></i></span>
            <div>
                <h6 class="fw-bold mb-0">{{ $entreprisesEnAttente->count() }} entreprise{{ $entreprisesEnAttente->count() > 1 ? 's' : '' }} à valider</h6>
                <div class="small text-muted">Vérifiez chaque entreprise (nom, email, téléphone) avant de l'autoriser à publier des offres.</div>
            </div>
        </div>
        <div class="d-grid gap-2">
            @foreach ($entreprisesEnAttente as $e)
                <div class="d-flex flex-column flex-md-row gap-2 align-items-md-center p-3 rounded-3" style="background: var(--us-surface-2)">
                    <a href="{{ route('admin.utilisateur.voir', $e->id) }}" class="d-flex align-items-center gap-2 text-decoration-none text-body flex-grow-1 min-w-0">
                        <x-avatar :user="$e" size="sm" />
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">{{ $e->nom_affiche }}</div>
                            <div class="small text-muted text-truncate">{{ $e->email }}@if ($e->telephone) · {{ $e->telephone_affiche }}@endif @if ($e->domaine_travail) · {{ $e->domaine_travail }}@endif @if ($e->adresse) · {{ $e->adresse }}@endif · inscrite {{ $e->created_at?->diffForHumans() }}</div>
                        </div>
                    </a>
                    <div class="d-flex gap-2 flex-shrink-0">
                        @include('admin.entreprises._validation', ['u' => $e, 'petit' => true])
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><x-stat icone="people" :valeur="$usersCount" libelle="Utilisateurs" /></div>
    <div class="col-6 col-xl-3"><x-stat icone="briefcase" :valeur="$offresCount" libelle="Offres de stage" couleur="info" /></div>
    <div class="col-6 col-xl-3"><x-stat icone="send" :valeur="$candidaturesCount" libelle="Candidatures" couleur="warning" /></div>
    <div class="col-6 col-xl-3"><x-stat icone="check2-circle" :valeur="$stagesValidés" libelle="Stages validés" couleur="success" /></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="surface p-4 h-100">
            <h6 class="fw-bold mb-1">Candidatures par statut</h6>
            <p class="small text-muted mb-4">{{ $candidaturesCount }} candidature{{ $candidaturesCount > 1 ? 's' : '' }} au total</p>
            <div class="d-grid gap-3">
                @foreach ($statuts as $cle => [$libelle, $couleur, $icone])
                    @php $n = $parStatut[$cle] ?? 0; $pct = round($n / $totalCand * 100); @endphp
                    <div title="{{ $libelle }} : {{ $n }} ({{ $pct }} %)">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><i class="bi bi-{{ $icone }} me-1 text-{{ $couleur }}"></i>{{ $libelle }}</span>
                            <span class="fw-semibold">{{ $n }} <span class="text-muted fw-normal">· {{ $pct }} %</span></span>
                        </div>
                        <div class="progress" style="height: 8px; background: var(--us-surface-2)" role="progressbar" aria-label="{{ $libelle }}" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar bg-{{ $couleur }} rounded-pill" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="surface p-4 h-100">
            <h6 class="fw-bold mb-1">Utilisateurs par rôle</h6>
            <p class="small text-muted mb-4">Taux d'insertion : <strong class="text-body">{{ $tauxInsertion }}</strong> étudiant{{ $tauxInsertion > 1 ? 's' : '' }} avec un stage validé</p>
            <div class="d-grid gap-3">
                @foreach ($roles as $cle => $libelle)
                    @php $n = $parRole[$cle] ?? 0; @endphp
                    <div class="d-flex align-items-center gap-3" title="{{ $libelle }} : {{ $n }}">
                        <span class="small" style="width: 110px">{{ $libelle }}</span>
                        <div class="flex-grow-1" style="height: 22px">
                            <div class="h-100 rounded-end" style="width: {{ max(2, $n / $maxRole * 100) }}%; background: var(--us-primary); border-radius: 0 4px 4px 0"></div>
                        </div>
                        <span class="small fw-semibold text-end" style="width: 32px">{{ $n }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="surface table-card">
    <div class="d-flex justify-content-between align-items-center p-4 pb-3">
        <h6 class="fw-bold mb-0">Dernières offres publiées</h6>
        <a href="{{ route('admin.offres') }}" class="btn btn-soft btn-sm">Tout voir</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Offre</th><th>Entreprise</th><th class="d-none d-md-table-cell">Lieu</th><th class="text-end">Candidats</th></tr></thead>
            <tbody>
                @forelse ($dernieresOffres as $offre)
                    <tr>
                        <td><a href="{{ route('offres.show', $offre->id) }}" class="fw-semibold text-body text-decoration-none">{{ $offre->titre }}</a></td>
                        <td class="text-muted">{{ $offre->entreprise->nom_affiche ?? '—' }}</td>
                        <td class="d-none d-md-table-cell text-muted">{{ $offre->lieu }}</td>
                        <td class="text-end"><span class="chip chip-primary">{{ $offre->candidatures_count }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Aucune offre.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
