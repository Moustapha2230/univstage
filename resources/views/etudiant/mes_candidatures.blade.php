@extends('layouts.app')

@section('title', 'Mes candidatures')

@section('content')
@php
    $compte = fn ($s) => $candidatures->filter(fn ($c) => in_array(strtolower($c->statut), (array) $s))->count();
    $etapes = ['en attente' => 1, 'entretien' => 2, 'valider' => 3, 'refuser' => 3];
@endphp
<x-page-header titre="Mes candidatures" sous-titre="Suivez l'avancement de chacune de vos candidatures." :fil="['Espace étudiant' => route('etudiant.profil'), 'Candidatures' => null]">
    <x-slot:actions>
        <a href="{{ route('etudiant.trouver_stage') }}" class="btn btn-primary"><i class="bi bi-search me-1"></i>Trouver un stage</a>
    </x-slot:actions>
</x-page-header>

<div class="container">
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><x-stat icone="send" :valeur="$candidatures->count()" libelle="Envoyées" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="hourglass-split" :valeur="$compte('en attente')" libelle="En attente" couleur="warning" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="calendar-event" :valeur="$compte('entretien')" libelle="Entretiens" couleur="info" /></div>
        <div class="col-6 col-lg-3"><x-stat icone="check2-circle" :valeur="$compte(['valider', 'validée'])" libelle="Acceptées" couleur="success" /></div>
    </div>

    @if ($candidatures->isEmpty())
        <x-empty icone="send" titre="Aucune candidature envoyée" texte="Trouvez une offre qui vous plaît et postulez en quelques clics.">
            <a href="{{ route('etudiant.trouver_stage') }}" class="btn btn-soft">Parcourir les offres</a>
        </x-empty>
    @else
        <div class="row g-4">
            @foreach ($candidatures as $candidature)
                @php
                    $statut = strtolower($candidature->statut);
                    $etape = $etapes[$statut] ?? 1;
                    $ton = $statut === 'refuser' ? 'danger' : ($statut === 'valider' ? 'success' : '');
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 p-4">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            @if ($candidature->offre?->entreprise)<x-avatar :user="$candidature->offre->entreprise" />@endif
                            <div class="min-w-0 flex-grow-1">
                                <a href="{{ $candidature->offre ? route('etudiant.offres.show', $candidature->offre->id) : '#' }}" class="fw-bold text-body text-decoration-none line-clamp-2">{{ $candidature->offre->titre ?? 'Offre supprimée' }}</a>
                                <div class="small text-muted">{{ $candidature->offre->entreprise->nom_affiche ?? 'Entreprise inconnue' }}</div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <x-statut :statut="$candidature->statut" />
                            @if ($candidature->offre)<span class="chip"><i class="bi bi-geo-alt"></i>{{ $candidature->offre->lieu }}</span>@endif
                        </div>
                        <div class="progress-steps {{ $ton }} mb-2">
                            @for ($i = 1; $i <= 3; $i++)<span class="{{ $i <= $etape ? 'on' : '' }}"></span>@endfor
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-3">
                            <span>Envoyée</span><span>Entretien</span><span>Décision</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                            <span class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $candidature->created_at?->diffForHumans() }}</span>
                            <div class="d-flex gap-2">
                                @if ($candidature->offre?->entreprise)
                                    <a href="{{ route('messagerie.conversation', $candidature->offre->entreprise->id) }}" class="btn btn-ghost btn-sm" title="Contacter"><i class="bi bi-chat-dots"></i></a>
                                @endif
                                <a href="{{ route('fichiers.cv_candidature', $candidature->id) }}" target="_blank" class="btn btn-soft btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>CV</a>
                                @unless ($statut === 'valider')
                                    <form method="POST" action="{{ route('etudiant.candidature.retirer', $candidature->id) }}" onsubmit="return confirm('Retirer cette candidature ? L\'entreprise ne la verra plus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-sm text-danger" title="Retirer la candidature"><i class="bi bi-trash3"></i></button>
                                    </form>
                                @endunless
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
