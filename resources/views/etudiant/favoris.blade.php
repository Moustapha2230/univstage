@extends('layouts.app')

@section('title', __('Mes favoris'))

@section('content')
<x-page-header :titre="__('Mes favoris')" :sous-titre="__('Les offres que vous avez mises de côté.')" :fil="['Espace étudiant' => route('etudiant.profil'), 'Favoris' => null]">
    <x-slot:actions>
        <a href="{{ route('etudiant.trouver_stage') }}" class="btn btn-primary"><i class="bi bi-search me-1"></i>{{ __('Trouver un stage') }}</a>
    </x-slot:actions>
</x-page-header>

<div class="container">
    @if ($offres->isEmpty())
        <x-empty icone="heart" :titre="__('Aucun favori pour l\'instant')" :texte="__('Cliquez sur le cœur d\'une offre pour la retrouver ici plus tard.')">
            <a href="{{ route('etudiant.trouver_stage') }}" class="btn btn-soft">{{ __('Parcourir les offres') }}</a>
        </x-empty>
    @else
        <div class="row g-4">
            @foreach ($offres as $offre)
                <div class="col-md-6 col-lg-4" data-favori-card>
                    <x-offre-card :offre="$offre" :lien="route('etudiant.offres.show', $offre->id)" :retirer-favori="true" />
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
