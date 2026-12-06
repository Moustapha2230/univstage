@extends('admin.layout')

@section('titre', 'Candidatures par offre')

@section('content')
@php
    $tri = $offres->sortByDesc('candidatures_count')->values();
    $max = max(1, $tri->max('candidatures_count') ?? 1);
@endphp
<div class="mb-4">
    <a href="{{ route('admin.stats.globales') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Statistiques</a>
    <h1 class="h3 mt-2 mb-1">Candidatures par offre</h1>
    <p class="text-muted mb-0">Nombre de candidatures reçues par chaque offre, de la plus demandée à la moins demandée.</p>
</div>

@if ($tri->isEmpty())
    <x-empty icone="bar-chart" titre="Aucune donnée" texte="Aucune offre n'a encore été publiée." />
@else
    <div class="surface p-4">
        <div class="d-grid gap-2">
            @foreach ($tri as $offre)
                <div class="d-flex align-items-center gap-3" title="{{ $offre->titre }} : {{ $offre->candidatures_count }} candidature(s)">
                    <a href="{{ route('offres.show', $offre->id) }}" class="small text-body text-decoration-none text-truncate" style="width: 38%; min-width: 140px">{{ $offre->titre }}</a>
                    <div class="flex-grow-1" style="height: 20px">
                        <div class="h-100" style="width: {{ max(1, $offre->candidatures_count / $max * 100) }}%; background: var(--us-primary); border-radius: 0 4px 4px 0; opacity: {{ $offre->candidatures_count ? 1 : .25 }}"></div>
                    </div>
                    <span class="small fw-semibold text-end" style="width: 28px">{{ $offre->candidatures_count }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
