@extends('layouts.app')

@section('title', __('Candidatures reçues'))

@section('content')
@php
    $onglets = ['' => 'Toutes', 'en attente' => 'En attente', 'entretien' => 'Entretien', 'valider' => 'Acceptées', 'refuser' => 'Refusées'];
    $onglets = array_map(fn ($l) => __($l), $onglets);
    $total = $compteurs->sum();
@endphp
<x-page-header :titre="__('Candidatures reçues')" :sous-titre="__('Acceptez, refusez ou proposez un entretien : l\'étudiant est notifié automatiquement.')" :fil="['Espace entreprise' => route('entreprise.offres.index'), 'Candidatures' => null]" />

<div class="container">
    <div class="d-flex gap-2 overflow-auto pb-2 mb-3">
        @foreach ($onglets as $cle => $libelle)
            @php $n = $cle === '' ? $total : ($compteurs[$cle] ?? 0); $actif = request('statut', '') === $cle; @endphp
            <a href="{{ route('entreprise.candidatures', $cle ? ['statut' => $cle] : []) }}" class="btn btn-sm text-nowrap {{ $actif ? 'btn-primary' : 'btn-ghost' }}">
                {{ __($libelle) }} <span class="ms-1 opacity-75">{{ $n }}</span>
            </a>
        @endforeach
    </div>

    @if ($candidatures->isEmpty())
        <x-empty icone="people" :titre="__('Aucune candidature')" :texte="__('Aucune candidature ne correspond à ce filtre.')" />
    @else
        <div class="row g-4">
            @foreach ($candidatures as $candidature)
                <div class="col-md-6 col-xl-4">@include('entreprise.offres._candidature')</div>
            @endforeach
        </div>
    @endif
</div>
@endsection
