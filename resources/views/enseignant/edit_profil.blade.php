@extends('layouts.app')

@section('title', 'Modifier le profil')

@section('content')
<x-page-header titre="Modifier le profil" :fil="['Mon profil' => route('enseignant.profil'), 'Modifier' => null]" />

<div class="container" style="max-width: 820px">
    <form action="{{ route('enseignant.profil.update') }}" method="POST" class="surface p-4 p-md-5" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            @include('partials.photo-picker', ['utilisateur' => $enseignant])
            <div class="col-md-6">
                <label class="form-label" for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $enseignant->prenom) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="nom">Nom</label>
                <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $enseignant->nom) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $enseignant->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="specialite">Spécialité</label>
                <input type="text" id="specialite" name="specialite" class="form-control" value="{{ old('specialite', $enseignant->specialite) }}">
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
            <a href="{{ route('enseignant.profil') }}" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
