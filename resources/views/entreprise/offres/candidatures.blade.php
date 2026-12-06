@extends('layouts.app')

@section('title', 'Candidatures — ' . $offre->titre)

@section('content')
<x-page-header :titre="$offre->titre" :sous-titre="$candidatures->count() . ' candidature(s) reçue(s) pour cette offre'" :fil="['Espace entreprise' => route('entreprise.offres.index'), 'Candidatures' => route('entreprise.candidatures'), $offre->titre => null]">
    <x-slot:actions>
        <a href="{{ route('entreprise.offres.edit', $offre->id) }}" class="btn btn-ghost"><i class="bi bi-pencil me-1"></i>Modifier l'offre</a>
    </x-slot:actions>
</x-page-header>

<div class="container">
    @if ($candidatures->isEmpty())
        <x-empty icone="people" titre="Aucune candidature pour le moment" texte="Les candidatures apparaîtront ici dès qu'un étudiant postulera." />
    @else
        <div class="row g-4">
            @foreach ($candidatures as $candidature)
                <div class="col-md-6 col-xl-4">@include('entreprise.offres._candidature')</div>
            @endforeach
        </div>
    @endif
</div>
@endsection
