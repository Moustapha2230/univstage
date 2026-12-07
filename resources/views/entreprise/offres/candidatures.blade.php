@extends('layouts.app')

@section('title', __('Candidatures') . ' — ' . $offre->titre)

@section('content')
<x-page-header :titre="$offre->titre" :sous-titre="trans_choice(':count candidature reçue pour cette offre|:count candidatures reçues pour cette offre', $candidatures->count())" :fil="['Espace entreprise' => route('entreprise.offres.index'), 'Candidatures' => route('entreprise.candidatures'), $offre->titre => null]">
    <x-slot:actions>
        <a href="{{ route('entreprise.offres.edit', $offre->id) }}" class="btn btn-ghost"><i class="bi bi-pencil me-1"></i>{{ __('Modifier l\'offre') }}</a>
    </x-slot:actions>
</x-page-header>

<div class="container">
    @if ($candidatures->isEmpty())
        <x-empty icone="people" :titre="__('Aucune candidature pour le moment')" :texte="__('Les candidatures apparaîtront ici dès qu\'un étudiant postulera.')" />
    @else
        <div class="row g-4">
            @foreach ($candidatures as $candidature)
                <div class="col-md-6 col-xl-4">@include('entreprise.offres._candidature')</div>
            @endforeach
        </div>
    @endif
</div>
@endsection
