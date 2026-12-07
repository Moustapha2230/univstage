@extends('layouts.app')

@section('title', __('Profil entreprise'))

@section('content')
<x-page-header :titre="__('Profil entreprise')" :sous-titre="__('Ces informations apparaissent sur votre page publique.')" :fil="['Espace entreprise' => route('entreprise.offres.index'), 'Profil' => null]">
    <x-slot:actions>
        <a href="{{ route('entreprises.show', $entreprise->id) }}" class="btn btn-ghost"><i class="bi bi-globe2 me-1"></i>{{ __('Voir la page publique') }}</a>
        <a href="{{ route('entreprise.profil.edit') }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>{{ __('Modifier') }}</a>
    </x-slot:actions>
</x-page-header>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="surface p-4 text-center">
                <x-avatar :user="$entreprise" size="xl" class="mx-auto mb-3" />
                <h4 class="mb-1">{{ $entreprise->nom_affiche }}</h4>
                <div class="text-muted mb-3">{{ $entreprise->domaine_travail ? __($entreprise->domaine_travail) : __('Domaine non renseigné') }}</div>
                <ul class="list-unstyled text-start d-grid gap-2 small mb-0 pt-3 border-top">
                    <li class="text-truncate"><i class="bi bi-envelope me-2 text-muted"></i>{{ $entreprise->email }}</li>
                    <li><i class="bi bi-whatsapp me-2 text-muted"></i>@if ($entreprise->telephone_affiche)<span dir="ltr">{{ $entreprise->telephone_affiche }}</span>@else{{ __('WhatsApp non renseigné') }}@endif</li>
                    <li><i class="bi bi-geo-alt me-2 text-muted"></i>{{ $entreprise->adresse ? __($entreprise->adresse) : __('Adresse non renseignée') }}</li>
                    <li><i class="bi bi-person me-2 text-muted"></i>{{ __('Contact :') }} {{ $entreprise->prenom ?: '—' }}</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="row g-3 mb-4">
                <div class="col-6"><x-stat icone="briefcase" :valeur="$offres->count()" :libelle="__('Offres publiées')" /></div>
                <div class="col-6"><x-stat icone="people" :valeur="$offres->sum('candidatures_count')" :libelle="__('Candidatures reçues')" couleur="info" /></div>
            </div>
            <h5 class="mb-3">{{ __('Dernières offres') }}</h5>
            @forelse ($offres->take(5) as $offre)
                <a href="{{ route('entreprise.candidatures.recues', $offre->id) }}" class="card card-hover p-3 mb-2 text-decoration-none d-flex flex-row align-items-center gap-3">
                    <span class="icon-box sm bg-soft-primary"><i class="bi bi-briefcase"></i></span>
                    <span class="flex-grow-1 min-w-0">
                        <span class="d-block fw-semibold text-body text-truncate">{{ $offre->titre }}</span>
                        <span class="small text-muted">{{ __($offre->lieu) }} · {{ __($offre->specialite) }}</span>
                    </span>
                    <span class="chip chip-primary"><i class="bi bi-people"></i>{{ $offre->candidatures_count }}</span>
                </a>
            @empty
                <x-empty icone="briefcase" :titre="__('Aucune offre')" :texte="__('Publiez votre première offre de stage.')">
                    @unless ($entreprise->en_attente_de_validation)
                        <a href="{{ route('entreprise.offres.create') }}" class="btn btn-soft">{{ __('Publier une offre') }}</a>
                    @endunless
                </x-empty>
            @endforelse
        </div>
    </div>
</div>
@endsection
