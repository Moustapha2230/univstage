@extends('admin.layout')

@section('titre', $utilisateur->nom_affiche)

@section('content')
@php $couleurs = ['etudiant' => 'primary', 'entreprise' => 'info', 'enseignant' => 'warning', 'admin' => 'danger']; @endphp
<a href="{{ route('admin.utilisateurs') }}" class="small text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Utilisateurs</a>

<div class="surface p-4 mt-2 mb-4 d-flex flex-column flex-md-row gap-4 align-items-md-center">
    <x-avatar :user="$utilisateur" size="xl" />
    <div class="flex-grow-1 min-w-0">
        <h1 class="h3 mb-1">{{ $utilisateur->nom_affiche }}</h1>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="status bg-soft-{{ $couleurs[$utilisateur->role] ?? 'secondary' }}">{{ ucfirst($utilisateur->role) }}</span>
            <span class="chip"><i class="bi bi-envelope"></i>{{ $utilisateur->email }}</span>
            <span class="chip"><i class="bi bi-calendar3"></i>Inscrit le {{ $utilisateur->created_at?->translatedFormat('d M Y') }}</span>
        </div>
    </div>
    <div class="d-flex gap-2">
        @if ($utilisateur->role === 'entreprise')
            <a href="{{ route('entreprises.show', $utilisateur->id) }}" class="btn btn-ghost" target="_blank"><i class="bi bi-globe2 me-1"></i>Page publique</a>
        @endif
        <a href="{{ route('admin.utilisateur.edit', $utilisateur->id) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Modifier</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="surface p-4">
            <h6 class="fw-bold mb-3">Informations</h6>
            <dl class="mb-0 d-grid gap-3 small">
                @foreach ([
                    'Nom' => $utilisateur->nom, 'Prénom' => $utilisateur->prenom,
                    'Niveau d\'études' => $utilisateur->niveau_etude, 'Spécialité' => $utilisateur->specialite,
                    'Établissement' => $utilisateur->etablissement, 'Domaine' => $utilisateur->domaine_travail,
                    'Adresse' => $utilisateur->adresse,
                ] as $libelle => $valeur)
                    @if ($valeur)
                        <div><dt class="text-muted fw-normal">{{ $libelle }}</dt><dd class="mb-0 fw-semibold">{{ $valeur }}</dd></div>
                    @endif
                @endforeach
                @if ($utilisateur->role === 'etudiant')
                    <div><dt class="text-muted fw-normal">Stage validé</dt><dd class="mb-0 fw-semibold">{{ $utilisateur->insertion_professionnelle ? 'Oui' : 'Non' }}</dd></div>
                    <div><dt class="text-muted fw-normal">CV</dt><dd class="mb-0">@if ($utilisateur->cv)<a href="{{ route('fichiers.cv_profil', $utilisateur->id) }}" target="_blank">Voir le CV</a>@else — @endif</dd></div>
                @endif
            </dl>
        </div>
    </div>

    <div class="col-lg-8 d-grid gap-4">
        @if ($utilisateur->role === 'entreprise')
            <div class="surface table-card">
                <h6 class="fw-bold p-4 pb-3 mb-0">Offres publiées ({{ $offres->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Offre</th><th>Lieu</th><th class="text-end">Candidats</th></tr></thead>
                        <tbody>
                            @forelse ($offres as $o)
                                <tr><td><a href="{{ route('offres.show', $o->id) }}" class="text-body fw-semibold text-decoration-none">{{ $o->titre }}</a></td><td class="text-muted">{{ $o->lieu }}</td><td class="text-end"><span class="chip chip-primary">{{ $o->candidatures_count }}</span></td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Aucune offre.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if ($utilisateur->role === 'etudiant')
            <div class="surface table-card">
                <h6 class="fw-bold p-4 pb-3 mb-0">Candidatures ({{ $candidatures->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Offre</th><th>Entreprise</th><th>Statut</th><th class="text-end">CV</th></tr></thead>
                        <tbody>
                            @forelse ($candidatures as $c)
                                <tr>
                                    <td class="fw-semibold">{{ $c->offre->titre ?? 'Offre supprimée' }}</td>
                                    <td class="text-muted">{{ $c->offre->entreprise->nom_affiche ?? '—' }}</td>
                                    <td><x-statut :statut="$c->statut" /></td>
                                    <td class="text-end"><a href="{{ route('fichiers.cv_candidature', $c->id) }}" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-file-earmark-pdf"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Aucune candidature.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if (in_array($utilisateur->role, ['etudiant', 'enseignant']))
            <div class="surface table-card">
                <h6 class="fw-bold p-4 pb-3 mb-0">Rapports ({{ $rapports->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>{{ $utilisateur->role === 'enseignant' ? 'Étudiant' : 'Enseignant' }}</th><th>Déposé le</th><th>Note</th><th class="text-end">Fichier</th></tr></thead>
                        <tbody>
                            @forelse ($rapports as $r)
                                <tr>
                                    <td class="fw-semibold">{{ $utilisateur->role === 'enseignant' ? ($r->etudiant->name ?? '—') : $r->enseignant_email }}</td>
                                    <td class="text-muted">{{ $r->created_at->translatedFormat('d M Y') }}</td>
                                    <td>@if (is_null($r->note))<span class="status bg-soft-warning">À corriger</span>@else<span class="status bg-soft-success">{{ $r->note }}/20</span>@endif</td>
                                    <td class="text-end"><a href="{{ route('fichiers.rapport', $r->id) }}" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-file-earmark-pdf"></i></a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Aucun rapport.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
