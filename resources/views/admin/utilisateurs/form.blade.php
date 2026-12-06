@php
    $isEdit = isset($utilisateur);
    $role = old('role', $utilisateur->role ?? 'etudiant');
@endphp
<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Rôle</label>
        <div class="row g-2">
            @foreach (['etudiant' => ['mortarboard', 'Étudiant'], 'entreprise' => ['buildings', 'Entreprise'], 'enseignant' => ['person-workspace', 'Enseignant']] as $valeur => [$icone, $libelle])
                <div class="col-4 role-option">
                    <input type="radio" name="role" id="role-{{ $valeur }}" value="{{ $valeur }}" @checked($role === $valeur) required>
                    <label for="role-{{ $valeur }}"><i class="bi bi-{{ $icone }}"></i>{{ $libelle }}</label>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="nom">Nom</label>
        <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $utilisateur->nom ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $utilisateur->prenom ?? '') }}" {{ $isEdit ? 'required' : '' }}>
    </div>
    <div class="col-12">
        <label class="form-label" for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $utilisateur->email ?? '') }}" required>
    </div>
    @unless ($isEdit)
        <div class="col-md-6">
            <label class="form-label" for="password">Mot de passe</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password_confirmation">Confirmation</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
        </div>

        <div class="col-12 champs-role" data-role="etudiant">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Niveau d'études</label><input type="text" name="niveau_etudes" class="form-control" value="{{ old('niveau_etudes') }}"></div>
                <div class="col-md-4"><label class="form-label">Spécialité</label><input type="text" name="specialite" class="form-control" value="{{ old('specialite') }}"></div>
                <div class="col-md-4"><label class="form-label">Établissement</label><input type="text" name="etablissement" class="form-control" value="{{ old('etablissement') }}"></div>
            </div>
        </div>
        <div class="col-12 champs-role" data-role="enseignant">
            <label class="form-label">Spécialité</label><input type="text" name="specialite" class="form-control" value="{{ old('specialite') }}">
        </div>
        <div class="col-12 champs-role" data-role="entreprise">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Domaine de travail</label><input type="text" name="domaine_travail" class="form-control" value="{{ old('domaine_travail') }}"></div>
                <div class="col-md-6"><label class="form-label">Adresse</label><input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}"></div>
            </div>
        </div>
    @endunless
</div>

<script>
    (function () {
        function maj() {
            const role = document.querySelector('input[name=role]:checked')?.value;
            document.querySelectorAll('.champs-role').forEach((bloc) => {
                const visible = bloc.dataset.role === role;
                bloc.classList.toggle('d-none', !visible);
                bloc.querySelectorAll('input').forEach((i) => i.disabled = !visible);
            });
        }
        document.querySelectorAll('input[name=role]').forEach((r) => r.addEventListener('change', maj));
        document.addEventListener('DOMContentLoaded', maj);
    })();
</script>
