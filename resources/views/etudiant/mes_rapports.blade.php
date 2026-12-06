@extends('layouts.app')

@section('title', 'Mes rapports')

@section('content')
<x-page-header titre="Mes rapports" sous-titre="Vos rapports de stage, leur note et le commentaire de l'enseignant." :fil="['Espace étudiant' => route('etudiant.profil'), 'Rapports' => null]">
    <x-slot:actions>
        <a href="{{ route('etudiant.rapport') }}" class="btn btn-primary"><i class="bi bi-cloud-arrow-up me-1"></i>Soumettre un rapport</a>
    </x-slot:actions>
</x-page-header>

<div class="container" style="max-width: 960px">
    @if ($rapports->isEmpty())
        <x-empty icone="file-earmark-text" titre="Aucun rapport soumis" texte="Déposez votre rapport de stage en PDF, votre enseignant sera notifié.">
            <a href="{{ route('etudiant.rapport') }}" class="btn btn-soft">Soumettre mon rapport</a>
        </x-empty>
    @else
        <div class="d-grid gap-3">
            @foreach ($rapports as $rapport)
                <div class="surface p-4 d-flex flex-column flex-md-row gap-4 align-items-md-center">
                    <span class="icon-box bg-soft-danger"><i class="bi bi-file-earmark-pdf"></i></span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold">Rapport du {{ $rapport->created_at->translatedFormat('d F Y') }}</div>
                        <div class="small text-muted">Enseignant : {{ $rapport->enseignant->name ?? $rapport->enseignant_email }}</div>
                        @if ($rapport->commentaire)
                            <div class="mt-2 p-3 rounded-3 small" style="background: var(--us-surface-2)"><i class="bi bi-quote me-1 text-primary"></i>{{ $rapport->commentaire }}</div>
                        @endif
                    </div>
                    <div class="text-md-center" style="min-width: 110px">
                        @if (!is_null($rapport->note))
                            <div class="stat-number {{ $rapport->note >= 10 ? 'text-success' : 'text-danger' }}">{{ $rapport->note }}<span class="fs-6 text-muted">/20</span></div>
                            <div class="small text-muted">Note finale</div>
                        @else
                            <span class="status bg-soft-warning">En correction</span>
                        @endif
                    </div>
                    <a href="{{ route('fichiers.rapport', $rapport->id) }}" class="btn btn-ghost" target="_blank"><i class="bi bi-download me-1"></i>Télécharger</a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
