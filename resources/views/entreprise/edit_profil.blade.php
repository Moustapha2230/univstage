@extends('layouts.app')

@section('title', 'Modifier le profil')

@section('content')
<x-page-header titre="Modifier le profil" sous-titre="Mettez à jour les informations de votre entreprise." :fil="['Profil' => route('entreprise.profil'), 'Modifier' => null]" />

<div class="container" style="max-width: 820px">
    <form action="{{ route('entreprise.profil.update') }}" method="POST" class="surface p-4 p-md-5" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            @include('partials.photo-picker', ['utilisateur' => $entreprise, 'libelle' => 'Logo de l\'entreprise'])
            <div class="col-md-6">
                <label class="form-label" for="nom">Nom de l'entreprise</label>
                <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $entreprise->nom) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="prenom">Personne à contacter</label>
                <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $entreprise->prenom) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $entreprise->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="domaine_travail">Domaine d'activité</label>
                <input type="text" id="domaine_travail" name="domaine_travail" class="form-control" value="{{ old('domaine_travail', $entreprise->domaine_travail) }}" placeholder="ex : Informatique">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="adresse">Adresse / ville</label>
                <input type="text" id="adresse" name="adresse" class="form-control" value="{{ old('adresse', $entreprise->adresse) }}">
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
            <a href="{{ route('entreprise.profil') }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
