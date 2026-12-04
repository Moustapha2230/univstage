@php
    $isEdit = isset($utilisateur);
@endphp

<div class="row">
    <div class="col-md-6">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" value="{{ old('nom', $utilisateur->nom ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label>Prénom</label>
        <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $utilisateur->prenom ?? '') }}">
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $utilisateur->email ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label>Mot de passe</label>
        <input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }}>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <label>Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" class="form-control" {{ $isEdit ? '' : 'required' }}>
    </div>
    <div class="col-md-6">
        <label>Rôle</label>
        <select name="role" id="role" class="form-control" onchange="toggleFields()" required>
            <option value="etudiant" {{ old('role', $utilisateur->role ?? '') == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
            <option value="enseignant" {{ old('role', $utilisateur->role ?? '') == 'enseignant' ? 'selected' : '' }}>Enseignant</option>
            <option value="entreprise" {{ old('role', $utilisateur->role ?? '') == 'entreprise' ? 'selected' : '' }}>Entreprise</option>
        </select>
    </div>
</div>

<!-- Champs dynamiques -->
<div id="etudiant-fields" class="row mt-3 d-none">
    <div class="col-md-4">
        <input type="text" name="niveau_etudes" class="form-control" placeholder="Niveau d'études" value="{{ old('niveau_etudes', $utilisateur->niveau_etudes ?? '') }}">
    </div>
    <div class="col-md-4">
        <input type="text" name="specialite" class="form-control" placeholder="Spécialité" value="{{ old('specialite', $utilisateur->specialite ?? '') }}">
    </div>
    <div class="col-md-4">
        <input type="text" name="etablissement" class="form-control" placeholder="Établissement" value="{{ old('etablissement', $utilisateur->etablissement ?? '') }}">
    </div>
</div>

<div id="enseignant-fields" class="row mt-3 d-none">
    <div class="col-md-12">
        <input type="text" name="specialite" class="form-control" placeholder="Spécialité" value="{{ old('specialite', $utilisateur->specialite ?? '') }}">
    </div>
</div>

<div id="entreprise-fields" class="row mt-3 d-none">
    <div class="col-md-6">
        <input type="text" name="domaine_travail" class="form-control" placeholder="Domaine de travail" value="{{ old('domaine_travail', $utilisateur->domaine_travail ?? '') }}">
    </div>
    <div class="col-md-6">
        <input type="text" name="adresse" class="form-control" placeholder="Adresse" value="{{ old('adresse', $utilisateur->adresse ?? '') }}">
    </div>
</div>

<script>
    function toggleFields() {
        const role = document.getElementById('role').value;
        document.getElementById('etudiant-fields').classList.toggle('d-none', role !== 'etudiant');
        document.getElementById('enseignant-fields').classList.toggle('d-none', role !== 'enseignant');
        document.getElementById('entreprise-fields').classList.toggle('d-none', role !== 'entreprise');
    }

    document.addEventListener('DOMContentLoaded', toggleFields);
</script>



