@extends('admin.layout')

@section('titre', 'Utilisateurs')

@section('content')
@php
    $couleurs = ['etudiant' => 'primary', 'entreprise' => 'info', 'admin' => 'danger'];
    $onglets = ['' => 'Tous', 'etudiant' => 'Étudiants', 'entreprise' => 'Entreprises'];
@endphp
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Utilisateurs</h1>
        <p class="text-muted mb-0">{{ $utilisateurs->total() }} compte{{ $utilisateurs->total() > 1 ? 's' : '' }} {{ request('role') || request('q') ? 'correspondant' . ($utilisateurs->total() > 1 ? 's' : '') : 'enregistré' . ($utilisateurs->total() > 1 ? 's' : '') }}.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.export.utilisateurs', request()->only('role', 'q')) }}" class="btn btn-ghost text-nowrap"><i class="bi bi-download me-1"></i>Export CSV</a>
        <a href="{{ route('admin.utilisateur.create') }}" class="btn btn-primary text-nowrap"><i class="bi bi-person-plus me-1"></i>Ajouter</a>
    </div>
</div>

<div class="d-flex flex-column flex-lg-row gap-3 justify-content-between mb-3">
    <div class="d-flex gap-2 overflow-auto">
        @foreach ($onglets as $cle => $libelle)
            @php $n = $cle === '' ? ($compteurs['etudiant'] ?? 0) + ($compteurs['entreprise'] ?? 0) : ($compteurs[$cle] ?? 0); @endphp
            <a href="{{ route('admin.utilisateurs', array_filter(['role' => $cle, 'q' => request('q')])) }}" class="btn btn-sm text-nowrap {{ request('role', '') === $cle && request('statut') !== 'attente' ? 'btn-primary' : 'btn-ghost' }}">{{ $libelle }} <span class="opacity-75 ms-1">{{ $n }}</span></a>
        @endforeach
        @if ($compteurs['attente'] ?? 0)
            <a href="{{ route('admin.utilisateurs', ['statut' => 'attente']) }}" class="btn btn-sm text-nowrap {{ request('statut') === 'attente' ? 'btn-warning' : 'btn-ghost' }}"><i class="bi bi-hourglass-split me-1"></i>À valider <span class="opacity-75 ms-1">{{ $compteurs['attente'] }}</span></a>
        @endif
    </div>
    <form method="GET" class="input-icon" style="min-width: 280px">
        <i class="bi bi-search"></i>
        <input type="hidden" name="role" value="{{ request('role') }}">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nom, prénom ou email…" aria-label="Rechercher un utilisateur">
    </form>
</div>

<div class="surface table-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Utilisateur</th><th class="d-none d-md-table-cell">Email</th><th>Rôle</th><th class="d-none d-lg-table-cell">Inscrit</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse ($utilisateurs as $utilisateur)
                    <tr>
                        <td>
                            <a href="{{ route('admin.utilisateur.voir', $utilisateur->id) }}" class="d-flex align-items-center gap-2 text-decoration-none text-body">
                                <x-avatar :user="$utilisateur" size="sm" />
                                <div class="min-w-0">
                                    <div class="fw-semibold text-truncate">{{ $utilisateur->nom_affiche }}</div>
                                    <div class="small text-muted d-md-none text-truncate">{{ $utilisateur->email }}</div>
                                </div>
                            </a>
                        </td>
                        <td class="d-none d-md-table-cell text-muted">{{ $utilisateur->email }}</td>
                        <td>
                            <span class="status bg-soft-{{ $couleurs[$utilisateur->role] ?? 'secondary' }}">{{ ucfirst($utilisateur->role) }}</span>
                            @if ($utilisateur->en_attente_de_validation)<span class="status bg-soft-warning ms-1">À valider</span>@endif
                        </td>
                        <td class="d-none d-lg-table-cell small text-muted">{{ $utilisateur->created_at?->translatedFormat('d M Y') }}</td>
                        <td class="text-end text-nowrap">
                            @include('admin.entreprises._validation', ['u' => $utilisateur, 'petit' => true])
                            <a href="{{ route('admin.utilisateur.voir', $utilisateur->id) }}" class="btn btn-ghost btn-sm" title="Voir"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.utilisateur.edit', $utilisateur->id) }}" class="btn btn-ghost btn-sm" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.utilisateur.supprimer', $utilisateur->id) }}" class="d-inline" onsubmit="return confirm('Supprimer définitivement cet utilisateur et toutes ses données ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm text-danger" title="Supprimer"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">Aucun utilisateur ne correspond.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4 d-flex justify-content-center">{{ $utilisateurs->links() }}</div>
@endsection
