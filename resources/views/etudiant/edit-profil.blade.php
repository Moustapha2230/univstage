@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2 class="mb-4 text-center">Modifier Mon Profil</h2>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Formulaire de profil -->
            <div class="card shadow mb-5">
                <div class="card-header bg-primary text-white text-center">
                    Informations personnelles
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('etudiant.profil.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" value="{{ old('nom', Auth::user()->nom) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', Auth::user()->prenom) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="niveau_etude" class="form-label">Niveau d'Étude</label>
                            <input type="text" name="niveau_etude" class="form-control" value="{{ old('niveau_etude', Auth::user()->niveau_etude) }}">
                        </div>

                        <div class="mb-3">
                            <label for="specialite" class="form-label">Spécialité</label>
                            <input type="text" name="specialite" class="form-control" value="{{ old('specialite', Auth::user()->specialite) }}">
                        </div>

                        <div class="mb-3">
                            <label for="etablissement" class="form-label">Établissement</label>
                            <input type="text" name="etablissement" class="form-control" value="{{ old('etablissement', Auth::user()->etablissement) }}">
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Formulaire de changement de mot de passe -->
            <div class="card shadow">
                <div class="card-header bg-warning text-dark text-center">
                    Changer le mot de passe
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('etudiant.motdepasse.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nouveau mot de passe</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Confirmation du mot de passe</label>
                            <input type="password" name="new_password_confirmation" class="form-control" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-warning">Changer le mot de passe</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@if (session('success'))
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
    <div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
        </div>
    </div>
</div>
@endif

@endsection


