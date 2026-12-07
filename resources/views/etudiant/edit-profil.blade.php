@extends('layouts.app')

@section('title', __('Paramètres du profil'))

@section('content')
@php $u = Auth::user(); @endphp
<x-page-header :titre="__('Paramètres du profil')" :sous-titre="__('Mettez à jour vos informations et votre mot de passe.')" :fil="['Mon profil' => route('etudiant.profil'), 'Paramètres' => null]" />

<div class="container" style="max-width: 900px">
    <div class="surface p-4 p-md-5 mb-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="icon-box bg-soft-primary"><i class="bi bi-person"></i></span>
            <div>
                <h5 class="mb-0">{{ __('Informations personnelles') }}</h5>
                <div class="small text-muted">{{ __('Visibles par les entreprises auxquelles vous postulez.') }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('etudiant.profil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                @include('partials.photo-picker', ['utilisateur' => $u])
                <div class="col-md-6">
                    <label for="prenom" class="form-label">{{ __('Prénom') }}</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $u->prenom) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="nom" class="form-label">{{ __('Nom') }}</label>
                    <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $u->nom) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">{{ __('Email') }}</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $u->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="telephone"><i class="bi bi-whatsapp text-success me-1"></i>WhatsApp <span class="text-muted fw-normal">{{ __('(facultatif)') }}</span></label>
                    <div class="input-group has-validation" dir="ltr">
                        <span class="input-group-text">+222</span>
                        <input type="tel" id="telephone" name="telephone" inputmode="tel" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $u->telephone) }}" placeholder="36 12 34 56">
                        @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="niveau_etude" class="form-label">{{ __('Niveau d\'études') }}</label>
                    <input type="text" id="niveau_etude" name="niveau_etude" class="form-control" value="{{ old('niveau_etude', $u->niveau_etude) }}" placeholder="{{ __('ex : Master 1') }}">
                </div>
                <div class="col-md-6">
                    <label for="specialite" class="form-label">{{ __('Spécialité') }}</label>
                    <input type="text" id="specialite" name="specialite" class="form-control" value="{{ old('specialite', $u->specialite) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('Mon CV') }}</label>
                    @if ($u->cv)
                        <div class="d-flex align-items-center gap-2 mb-2 small">
                            <span class="status bg-soft-success">{{ __('CV enregistré') }}</span>
                            <a href="{{ route('fichiers.cv_profil', $u->id) }}" target="_blank">{{ __('Voir mon CV') }}</a>
                        </div>
                    @endif
                    <label class="dropzone d-block py-3">
                        <input type="file" name="cv" accept=".pdf">
                        <i class="bi bi-file-earmark-person fs-3 text-primary"></i>
                        <div class="fw-semibold" data-file-name>{{ $u->cv ? __('Remplacer mon CV') : __('Ajouter mon CV') }} {{ __('(PDF, 2 Mo max)') }}</div>
                        <div class="small text-muted">{{ __('Il sera proposé automatiquement quand vous postulez.') }}</div>
                    </label>
                    @error('cv')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary px-4">{{ __('Enregistrer') }}</button>
            </div>
        </form>
    </div>

    <div class="surface p-4 p-md-5">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="icon-box bg-soft-warning"><i class="bi bi-shield-lock"></i></span>
            <div>
                <h5 class="mb-0">{{ __('Mot de passe') }}</h5>
                <div class="small text-muted">{{ __('8 caractères minimum.') }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('etudiant.motdepasse.update') }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label for="current_password" class="form-label">{{ __('Mot de passe actuel') }}</label>
                    <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="new_password" class="form-label">{{ __('Nouveau mot de passe') }}</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="new_password_confirmation" class="form-label">{{ __('Confirmation') }}</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-ghost px-4">{{ __('Changer le mot de passe') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
