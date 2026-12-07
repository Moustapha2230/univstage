@extends('layouts.app')

@section('title', $entreprise->nom_affiche)

@section('content')
@php
    $moi = auth()->user();
    if ($moi && $moi->role === 'etudiant') { $moi->load('favoris'); }
    $totalCandidatures = $offres->sum('candidatures_count');
@endphp

<section class="hero py-5">
    <div class="container">
        <nav aria-label="{{ __('Fil d\'Ariane') }}">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('accueil') }}"><i class="bi bi-house"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('entreprises.index') }}">{{ __('Entreprises') }}</a></li>
                <li class="breadcrumb-item active">{{ $entreprise->nom_affiche }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-4 mt-3">
            <x-avatar :user="$entreprise" size="xl" />
            <div class="flex-grow-1">
                <h1 class="mb-2" style="font-size: clamp(1.8rem, 4vw, 2.6rem)">{{ $entreprise->nom_affiche }}</h1>
                <div class="d-flex flex-wrap gap-2">
                    @if ($entreprise->domaine_travail)<span class="chip chip-primary"><i class="bi bi-bookmark"></i>{{ __($entreprise->domaine_travail) }}</span>@endif
                    @if ($entreprise->adresse)<span class="chip"><i class="bi bi-geo-alt"></i>{{ __($entreprise->adresse) }}</span>@endif
                    <span class="chip"><i class="bi bi-calendar3"></i>{{ __('Membre depuis :date', ['date' => $entreprise->created_at?->translatedFormat('F Y')]) }}</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if ($entreprise->telephone && (!$moi || $moi->id !== $entreprise->id))
                    <a href="{{ $entreprise->whatsappUrl(__('Bonjour, je vous contacte depuis UnivStage au sujet de vos offres de stage.')) }}" target="_blank" rel="noopener" class="btn btn-whatsapp"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a>
                @endif
                @auth
                    @if ($moi->id === $entreprise->id)
                        <a href="{{ route('entreprise.profil.edit') }}" class="btn btn-ghost"><i class="bi bi-pencil me-1"></i>{{ __('Modifier') }}</a>
                    @else
                        <a href="{{ route('messagerie.conversation', $entreprise->id) }}" class="btn btn-primary"><i class="bi bi-chat-dots me-1"></i>{{ __('Contacter') }}</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary"><i class="bi bi-chat-dots me-1"></i>{{ __('Contacter') }}</a>
                @endauth
            </div>
        </div>
    </div>
</section>

<div class="container mt-4">
    <div class="row g-4">
        <aside class="col-lg-4 order-lg-last">
            <div class="row g-3">
                <div class="col-6 col-lg-12"><x-stat icone="briefcase" :valeur="$offres->count()" :libelle="__('Offres publiées')" /></div>
                <div class="col-6 col-lg-12"><x-stat icone="people" :valeur="$totalCandidatures" :libelle="__('Candidatures reçues')" couleur="info" /></div>
            </div>
            <div class="surface p-4 mt-3">
                <h6 class="fw-bold mb-3">{{ __('Contact') }}</h6>
                <ul class="list-unstyled d-grid gap-2 small mb-0">
                    <li class="text-truncate"><i class="bi bi-envelope me-2 text-muted"></i>{{ $entreprise->email }}</li>
                    @if ($entreprise->telephone)<li><i class="bi bi-whatsapp me-2 text-muted"></i><span dir="ltr">{{ $entreprise->telephone_affiche }}</span></li>@endif
                    @if ($entreprise->adresse)<li><i class="bi bi-geo-alt me-2 text-muted"></i>{{ __($entreprise->adresse) }}</li>@endif
                    @if ($entreprise->prenom)<li><i class="bi bi-person me-2 text-muted"></i>{{ $entreprise->prenom }}</li>@endif
                </ul>
            </div>
        </aside>

        <div class="col-lg-8">
            <h4 class="mb-3">{{ __('Offres de stage') }} <span class="text-muted fw-normal">({{ $offres->count() }})</span></h4>
            @if ($offres->isEmpty())
                <x-empty icone="briefcase" :titre="__('Aucune offre en ce moment')" :texte="__('Cette entreprise n\'a pas encore publié d\'offre de stage.')" />
            @else
                <div class="row g-4">
                    @foreach ($offres as $offre)
                        @php $offre->setRelation('entreprise', $entreprise); @endphp
                        <div class="col-md-6">
                            <x-offre-card :offre="$offre" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
