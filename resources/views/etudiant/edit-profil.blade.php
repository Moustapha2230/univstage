@extends('layouts.app')

@section('title', 'Paramètres du profil')

@section('content')
@php $u = Auth::user(); @endphp
<x-page-header titre="Paramètres du profil" sous-titre="Mettez à jour vos informations et votre mot de passe." :fil="['Mon profil' => route('etudiant.profil'), 'Paramètres' => null]" />

<div class="container" style="max-width: 900px">
    <div class="surface p-4 p-md-5 mb-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="icon-box bg-soft-primary"><i class="bi bi-person"></i></span>
            <div>
                <h5 class="mb-0">Informations personnelles</h5>
                <div class="small text-muted">Visibles par les entreprises auxquelles vous postulez.</div>
            </div>
        </div>
        <form method="POST" action="{{ route('etudiant.profil.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                @include('partials.photo-picker', ['utilisateur' => $u])
                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $u->prenom) }}" required>
                </div>
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $u->nom) }}" required>
                </div>
                <div class="col-12">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $u->email) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="niveau_etude" class="form-label">Niveau d'études</label>
                    <input type="text" id="niveau_etude" name="niveau_etude" class="form-control" value="{{ old('niveau_etude', $u->niveau_etude) }}" placeholder="ex : Master 1">
                </div>
                <div class="col-md-4">
                    <label for="specialite" class="form-label">Spécialité</label>
                    <input type="text" id="specialite" name="specialite" class="form-control" value="{{ old('specialite', $u->specialite) }}">
                </div>
                <div class="col-md-4">
                    <label for="etablissement" class="form-label">Établissement</label>
                    <input type="text" id="etablissement" name="etablissement" class="form-control" value="{{ old('etablissement', $u->etablissement) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Mon CV</label>
                    @if ($u->cv)
                        <div class="d-flex align-items-center gap-2 mb-2 small">
                            <span class="status bg-soft-success">CV enregistré</span>
                            <a href="{{ route('fichiers.cv_profil', $u->id) }}" target="_blank">Voir mon CV</a>
                        </div>
                    @endif
                    <label class="dropzone d-block py-3">
                        <input type="file" name="cv" accept=".pdf">
                        <i class="bi bi-file-earmark-person fs-3 text-primary"></i>
                        <div class="fw-semibold" data-file-name>{{ $u->cv ? 'Remplacer mon CV' : 'Ajouter mon CV' }} (PDF, 2 Mo max)</div>
                        <div class="small text-muted">Il sera proposé automatiquement quand vous postulez.</div>
                    </label>
                    @error('cv')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
            </div>
        </form>
    </div>

    <div class="surface p-4 p-md-5">
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="icon-box bg-soft-warning"><i class="bi bi-shield-lock"></i></span>
            <div>
                <h5 class="mb-0">Mot de passe</h5>
                <div class="small text-muted">8 caractères minimum.</div>
            </div>
        </div>
        <form method="POST" action="{{ route('etudiant.motdepasse.update') }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label for="current_password" class="form-label">Mot de passe actuel</label>
                    <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="new_password" class="form-label">Nouveau mot de passe</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="new_password_confirmation" class="form-label">Confirmation</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-ghost px-4">Changer le mot de passe</button>
            </div>
        </form>
    </div>
</div>
@endsection
