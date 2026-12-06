@extends('layouts.app')

@section('title', 'Tableau de bord entreprise')

@section('content')
<x-page-header titre="Bonjour, {{ auth()->user()->nom_affiche }}" sous-titre="Gérez vos offres de stage et suivez les candidatures reçues." :fil="['Espace entreprise' => null]">
    <x-slot:actions>
        <a href="{{ route('entreprises.show', auth()->id()) }}" class="btn btn-ghost"><i class="bi bi-globe2 me-1"></i>Page publique</a>
        <a href="{{ route('entreprise.offres.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Publier une offre</a>
    </x-slot:actions>
</x-page-header>

<div class="container">
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><x-stat icone="briefcase" :valeur="$stats['offres']" libelle="Offres publiées" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="people" :valeur="$stats['candidatures']" libelle="Candidatures reçues" couleur="info" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="hourglass-split" :valeur="$stats['en_attente']" libelle="À traiter" couleur="warning" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="check2-circle" :valeur="$stats['acceptees']" libelle="Stagiaires acceptés" couleur="success" /></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Mes offres</h4>
        @if ($stats['en_attente'])
            <a href="{{ route('entreprise.candidatures', ['statut' => 'en attente']) }}" class="btn btn-soft btn-sm">{{ $stats['en_attente'] }} candidature{{ $stats['en_attente'] > 1 ? 's' : '' }} à traiter <i class="bi bi-arrow-right ms-1"></i></a>
        @endif
    </div>

    @if ($offres->isEmpty())
        <x-empty icone="briefcase" titre="Aucune offre publiée" texte="Publiez votre première offre de stage pour recevoir des candidatures.">
            <a href="{{ route('entreprise.offres.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Publier une offre</a>
        </x-empty>
    @else
        <div class="surface table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Offre</th>
                            <th class="d-none d-md-table-cell">Lieu</th>
                            <th class="d-none d-lg-table-cell">Période</th>
                            <th>Candidats</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($offres as $offre)
                            <tr>
                                <td style="min-width: 220px">
                                    <a href="{{ route('offres.show', $offre->id) }}" class="fw-semibold text-body text-decoration-none">{{ $offre->titre }}</a>
                                    <div class="small text-muted">{{ $offre->specialite }} · publiée {{ $offre->created_at?->diffForHumans() }}</div>
                                </td>
                                <td class="d-none d-md-table-cell"><span class="chip"><i class="bi bi-geo-alt"></i>{{ $offre->lieu }}</span></td>
                                <td class="d-none d-lg-table-cell small text-muted text-nowrap">
                                    {{ \Carbon\Carbon::parse($offre->date_debut)->translatedFormat('d M') }} → {{ \Carbon\Carbon::parse($offre->date_fin)->translatedFormat('d M Y') }}
                                </td>
                                <td>
                                    <a href="{{ route('entreprise.candidatures.recues', $offre->id) }}" class="chip chip-primary text-decoration-none"><i class="bi bi-people"></i>{{ $offre->candidatures_count }}</a>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('entreprise.candidatures.recues', $offre->id) }}" class="btn btn-ghost btn-sm" title="Candidatures"><i class="bi bi-person-lines-fill"></i></a>
                                    <a href="{{ route('entreprise.offres.edit', $offre->id) }}" class="btn btn-ghost btn-sm" title="Modifier"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('entreprise.offres.destroy', $offre->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette offre et ses candidatures ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-ghost btn-sm text-danger" type="submit" title="Supprimer"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
