@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
@php $roleChoisi = old('role', request('role', 'etudiant')); @endphp
<div class="auth-wrap">
    @include('partials.auth-side', ['titre' => 'Rejoignez UnivStage en 1 minute.'])
    <div class="auth-form">
        <div class="auth-card" style="max-width: 560px">
            <h2 class="mb-1">Créer un compte</h2>
            <p class="text-muted mb-4">Déjà inscrit ? <a href="{{ route('login') }}" class="fw-semibold">Connectez-vous</a></p>

            <form method="POST" action="{{ route('register') }}" data-loading>
                @csrf
                <label class="form-label">Je suis…</label>
                <div class="row g-2 mb-4">
                    @foreach (['etudiant' => ['mortarboard', 'Étudiant'], 'entreprise' => ['buildings', 'Entreprise'], 'enseignant' => ['person-workspace', 'Enseignant']] as $valeur => [$icone, $libelle])
                        <div class="col-4 role-option">
                            <input type="radio" name="role" id="role-{{ $valeur }}" value="{{ $valeur }}" @checked($roleChoisi === $valeur) required>
                            <label for="role-{{ $valeur }}"><i class="bi bi-{{ $icone }}"></i>{{ $libelle }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="nom" data-label-entreprise="Nom de l'entreprise" data-label-defaut="Nom">Nom</label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom') }}" class="form-control @error('nom') is-invalid @enderror" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="prenom" data-label-entreprise="Personne à contacter" data-label-defaut="Prénom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" class="form-control @error('prenom') is-invalid @enderror" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="password_confirmation">Confirmation</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    {{-- Champs selon le rôle (désactivés quand masqués pour ne pas être envoyés en double) --}}
                    <div class="col-12 champs-role" data-role="etudiant">
                        <div class="row g-3">
                            <div class="col-sm-4">
                                <label class="form-label" for="niveau_etude">Niveau</label>
                                <input type="text" id="niveau_etude" name="niveau_etude" value="{{ old('niveau_etude') }}" class="form-control" placeholder="Licence 3">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="specialite_e">Spécialité</label>
                                <input type="text" id="specialite_e" name="specialite" value="{{ old('specialite') }}" class="form-control" placeholder="Informatique">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="etablissement">Établissement</label>
                                <input type="text" id="etablissement" name="etablissement" value="{{ old('etablissement') }}" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 champs-role" data-role="enseignant">
                        <label class="form-label" for="specialite_p">Spécialité enseignée</label>
                        <input type="text" id="specialite_p" name="specialite" value="{{ old('specialite') }}" class="form-control">
                    </div>
                    <div class="col-12 champs-role" data-role="entreprise">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="domaine_travail">Domaine d'activité</label>
                                <input type="text" id="domaine_travail" name="domaine_travail" value="{{ old('domaine_travail') }}" class="form-control" placeholder="Informatique">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="adresse">Ville / adresse</label>
                                <input type="text" id="adresse" name="adresse" value="{{ old('adresse') }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Créer mon compte</button>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
    (function () {
        function maj() {
            const role = document.querySelector('input[name=role]:checked')?.value;
            document.querySelectorAll('.champs-role').forEach((bloc) => {
                const visible = bloc.dataset.role === role;
                bloc.classList.toggle('d-none', !visible);
                bloc.querySelectorAll('input').forEach((i) => i.disabled = !visible);
            });
            document.querySelectorAll('[data-label-entreprise]').forEach((l) => {
                l.textContent = role === 'entreprise' ? l.dataset.labelEntreprise : l.dataset.labelDefaut;
            });
        }
        document.querySelectorAll('input[name=role]').forEach((r) => r.addEventListener('change', maj));
        maj();
    })();
</script>
@endpush
@endsection
