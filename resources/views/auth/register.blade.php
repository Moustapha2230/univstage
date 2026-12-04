@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(to right, #74ebd5, #ACB6E5);
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .fade-in {
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.4s ease-in-out;
    }

    .fade-in.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white text-center">
                <h4>Créer un compte</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nom & Prénom -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nom</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Prénom</label>
                            <input type="text" name="prenom" class="form-control" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <!-- Mot de passe -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <!-- Rôle -->
                    <div class="mb-3">
                        <label>Rôle</label>
                        <select name="role" id="role" class="form-select" required onchange="afficherChamps()">
                            <option value="">-- Choisissez un rôle --</option>
                            <option value="etudiant">Étudiant</option>
                            <option value="enseignant">Enseignant</option>
                            <option value="entreprise">Entreprise</option>
                        </select>
                    </div>

                    <!-- Champs Étudiant -->
                    <div id="champs_etudiant" class="fade-in">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label>Niveau d'études</label>
                                <input type="text" name="niveau_etude" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Spécialité</label>
                                <input type="text" name="specialite" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Établissement</label>
                                <input type="text" name="etablissement" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Champs Enseignant -->
                    <div id="champs_enseignant" class="fade-in">
                        <div class="mb-3">
                            <label>Spécialité</label>
                            <input type="text" name="specialite" class="form-control">
                        </div>
                    </div>

                    <!-- Champs Entreprise -->
                    <div id="champs_entreprise" class="fade-in">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Domaine de travail</label>
                                <input type="text" name="domaine_travail" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Adresse</label>
                                <input type="text" name="adresse" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary px-4">S'inscrire</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function afficherChamps() {
        const role = document.getElementById('role').value;

        document.getElementById('champs_etudiant').classList.remove('show');
        document.getElementById('champs_enseignant').classList.remove('show');
        document.getElementById('champs_entreprise').classList.remove('show');

        if (role === 'etudiant') {
            document.getElementById('champs_etudiant').classList.add('show');
        } else if (role === 'enseignant') {
            document.getElementById('champs_enseignant').classList.add('show');
        } else if (role === 'entreprise') {
            document.getElementById('champs_entreprise').classList.add('show');
        }
    }
</script>
@endsection





