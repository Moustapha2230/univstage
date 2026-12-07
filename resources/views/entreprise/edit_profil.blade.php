@extends('layouts.app')

@section('title', __('Modifier le profil'))

@section('content')
<x-page-header :titre="__('Modifier le profil')" :sous-titre="__('Mettez à jour les informations de votre entreprise.')" :fil="['Profil' => route('entreprise.profil'), 'Modifier' => null]" />

<div class="container" style="max-width: 820px">
    <form action="{{ route('entreprise.profil.update') }}" method="POST" class="surface p-4 p-md-5" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            @include('partials.photo-picker', ['utilisateur' => $entreprise, 'libelle' => 'Logo de l\'entreprise'])
            <div class="col-md-6">
                <label class="form-label" for="nom">{{ __('Nom de l\'entreprise') }}</label>
                <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $entreprise->nom) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="prenom">{{ __('Personne à contacter') }}</label>
                <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $entreprise->prenom) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="email">{{ __('Email') }}</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $entreprise->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="domaine_travail">{{ __('Domaine d\'activité') }}</label>
                <input type="text" id="domaine_travail" name="domaine_travail" class="form-control" value="{{ old('domaine_travail', $entreprise->domaine_travail) }}" placeholder="{{ __('ex : Informatique') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="adresse">{{ __('Adresse / ville') }}</label>
                <input type="text" id="adresse" name="adresse" class="form-control" value="{{ old('adresse', $entreprise->adresse) }}" list="villes" placeholder="{{ __('ex : Nouakchott') }}">
                @include('partials.villes')
            </div>
            <div class="col-md-6">
                <label class="form-label" for="telephone"><i class="bi bi-whatsapp text-success me-1"></i>WhatsApp <span class="text-muted fw-normal">{{ __('(facultatif)') }}</span></label>
                <div class="input-group has-validation" dir="ltr">
                    <span class="input-group-text">+222</span>
                    <input type="tel" id="telephone" name="telephone" inputmode="tel" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $entreprise->telephone) }}" placeholder="36 12 34 56">
                    @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top">
            <a href="{{ route('entreprise.profil') }}" class="btn btn-ghost">{{ __('Annuler') }}</a>
            <button type="submit" class="btn btn-primary px-4">{{ __('Enregistrer') }}</button>
        </div>
    </form>
</div>
@endsection
