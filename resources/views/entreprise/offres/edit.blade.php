@extends('layouts.app')

@section('title', 'Modifier l\'offre')

@section('content')
<x-page-header titre="Modifier l'offre" :sous-titre="$offre->titre" :fil="['Espace entreprise' => route('entreprise.offres.index'), 'Modifier' => null]" />

<div class="container" style="max-width: 900px">
    <form method="POST" action="{{ route('entreprise.offres.update', $offre->id) }}" class="surface p-4 p-md-5" data-loading>
        @csrf
        @method('PUT')
        @include('entreprise.offres._form', ['offre' => $offre])
        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-4 border-top">
            <a href="{{ route('entreprise.offres.index') }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2 me-2"></i>Enregistrer les modifications</button>
        </div>
    </form>
</div>
@endsection
