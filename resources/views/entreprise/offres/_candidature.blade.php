{{-- Carte d'une candidature reçue. Variable : $candidature --}}
@php $etudiant = $candidature->etudiant; @endphp
<div class="card h-100 p-4">
    <div class="d-flex align-items-start gap-3 mb-3">
        @if ($etudiant)<x-avatar :user="$etudiant" />@endif
        <div class="min-w-0 flex-grow-1">
            <div class="fw-bold text-truncate">{{ $etudiant->name ?? 'Étudiant supprimé' }}</div>
            <div class="small text-muted text-truncate">{{ $etudiant->email ?? '' }}</div>
        </div>
        <x-statut :statut="$candidature->statut" />
    </div>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="chip chip-primary"><i class="bi bi-briefcase"></i>{{ \Illuminate\Support\Str::limit($candidature->offre->titre ?? '', 34) }}</span>
        @if ($etudiant?->niveau_etude)<span class="chip"><i class="bi bi-mortarboard"></i>{{ $etudiant->niveau_etude }}</span>@endif
        @if ($etudiant?->etablissement)<span class="chip"><i class="bi bi-bank"></i>{{ $etudiant->etablissement }}</span>@endif
    </div>
    <p class="small text-muted line-clamp-3 mb-3">{{ $candidature->lettre_motivation }}</p>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('fichiers.cv_candidature', $candidature->id) }}" target="_blank" class="btn btn-soft btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>CV</a>
        <button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#lettre{{ $candidature->id }}"><i class="bi bi-envelope-paper me-1"></i>Lettre</button>
        @if ($etudiant)
            <a href="{{ route('messagerie.conversation', $etudiant->id) }}" class="btn btn-ghost btn-sm"><i class="bi bi-chat-dots me-1"></i>Message</a>
        @endif
    </div>
    <form method="POST" action="{{ route('entreprise.candidature.action', $candidature->id) }}" class="mt-auto pt-3 border-top d-flex gap-2">
        @csrf
        <button name="action" value="valider" class="btn btn-sm flex-fill {{ $candidature->statut === 'valider' ? 'btn-success' : 'btn-ghost' }}" title="Accepter"><i class="bi bi-check-lg me-1"></i><span class="d-none d-sm-inline">Accepter</span></button>
        <button name="action" value="entretien" class="btn btn-sm flex-fill {{ $candidature->statut === 'entretien' ? 'btn-info text-white' : 'btn-ghost' }}" title="Entretien"><i class="bi bi-calendar-event me-1"></i><span class="d-none d-sm-inline">Entretien</span></button>
        <button name="action" value="refuser" class="btn btn-sm flex-fill {{ $candidature->statut === 'refuser' ? 'btn-danger' : 'btn-ghost' }}" title="Refuser"><i class="bi bi-x-lg me-1"></i><span class="d-none d-sm-inline">Refuser</span></button>
    </form>
</div>

<div class="modal fade" id="lettre{{ $candidature->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header">
                <h5 class="modal-title">Lettre de motivation — {{ $etudiant->name ?? '' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" style="white-space: pre-line; line-height: 1.7">{{ $candidature->lettre_motivation }}</div>
        </div>
    </div>
</div>
