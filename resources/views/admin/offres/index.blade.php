@extends('admin.layout')

@section('titre', 'Offres de stage')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Offres de stage</h1>
        <p class="text-muted mb-0">{{ $offres->total() }} offre{{ $offres->total() > 1 ? 's' : '' }}{{ (request()->filled('q') || request()->filled('specialite')) ? ' correspondant à la recherche' : ' publiées sur la plateforme' }}.</p>
    </div>
    <a href="{{ route('admin.export.offres', request()->only('q', 'specialite')) }}" class="btn btn-ghost"><i class="bi bi-download me-1"></i>Export CSV</a>
</div>

<form method="GET" class="surface p-2 d-flex flex-column flex-md-row gap-2 mb-3">
    <div class="input-icon flex-grow-1">
        <i class="bi bi-search"></i>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control border-0 shadow-none" placeholder="Titre, description, entreprise…">
    </div>
    <select name="specialite" class="form-select border-0 shadow-none" style="max-width: 240px" onchange="this.form.submit()">
        <option value="">Toutes les spécialités</option>
        @foreach ($specialites as $s)
            <option value="{{ $s }}" @selected(request('specialite') == $s)>{{ $s }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary">Filtrer</button>
</form>

<div class="surface table-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr><th>Titre</th><th class="d-none d-md-table-cell">Spécialité</th><th>Entreprise</th><th class="d-none d-lg-table-cell">Période</th><th>Candidats</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($offres as $offre)
                    <tr>
                        <td style="min-width: 200px"><a href="{{ route('offres.show', $offre->id) }}" target="_blank" class="fw-semibold text-body text-decoration-none">{{ $offre->titre }}</a><div class="small text-muted">{{ $offre->lieu }}</div></td>
                        <td class="d-none d-md-table-cell"><span class="chip">{{ $offre->specialite ?? '—' }}</span></td>
                        <td>
                            @if ($offre->entreprise)
                                <a href="{{ route('admin.utilisateur.voir', $offre->entreprise->id) }}" class="d-flex align-items-center gap-2 text-body text-decoration-none"><x-avatar :user="$offre->entreprise" size="sm" /><span class="text-truncate">{{ $offre->entreprise->nom_affiche }}</span></a>
                            @else — @endif
                        </td>
                        <td class="d-none d-lg-table-cell small text-muted text-nowrap">{{ \Carbon\Carbon::parse($offre->date_debut)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($offre->date_fin)->format('d/m/Y') }}</td>
                        <td><span class="chip chip-primary">{{ $offre->candidatures_count }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.offres.edit', $offre->id) }}" class="btn btn-ghost btn-sm" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.offres.supprimer', $offre->id) }}" class="d-inline" onsubmit="return confirm('Supprimer cette offre et ses {{ $offre->candidatures_count }} candidature(s) ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm text-danger" title="Supprimer"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Aucune offre ne correspond.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4 d-flex justify-content-center">{{ $offres->links() }}</div>
@endsection
