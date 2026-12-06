@extends('layouts.app')

@section('title', 'Trouver un stage')

@section('content')
<x-page-header titre="Trouver un stage" sous-titre="Filtrez les offres, ajoutez-les à vos favoris et postulez en quelques clics." :fil="['Espace étudiant' => route('etudiant.profil'), 'Trouver un stage' => null]">
    <x-slot:actions>
        <a href="{{ route('etudiant.favoris') }}" class="btn btn-ghost"><i class="bi bi-heart me-1"></i>Mes favoris</a>
        <a href="{{ route('etudiant.candidatures') }}" class="btn btn-soft"><i class="bi bi-send me-1"></i>Mes candidatures</a>
    </x-slot:actions>
</x-page-header>
@include('offres._liste', ['action' => route('etudiant.trouver_stage'), 'lienEtudiant' => true])
@endsection
