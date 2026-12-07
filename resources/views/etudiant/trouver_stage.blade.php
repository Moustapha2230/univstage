@extends('layouts.app')

@section('title', __('Trouver un stage'))

@section('content')
<x-page-header :titre="__('Trouver un stage')" :sous-titre="__('Filtrez les offres, ajoutez-les à vos favoris et postulez en quelques clics.')" :fil="['Espace étudiant' => route('etudiant.profil'), 'Trouver un stage' => null]">
    <x-slot:actions>
        <a href="{{ route('etudiant.favoris') }}" class="btn btn-ghost"><i class="bi bi-heart me-1"></i>{{ __('Mes favoris') }}</a>
        <a href="{{ route('etudiant.candidatures') }}" class="btn btn-soft"><i class="bi bi-send me-1"></i>{{ __('Mes candidatures') }}</a>
    </x-slot:actions>
</x-page-header>
@include('offres._liste', ['action' => route('etudiant.trouver_stage'), 'lienEtudiant' => true])
@endsection
