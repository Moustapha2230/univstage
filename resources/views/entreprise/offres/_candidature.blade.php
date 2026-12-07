{{-- Carte d'une candidature reçue. Variable : $candidature --}}
@php $etudiant = $candidature->candidat; @endphp
<div class="card h-100 p-4">
    <div class="d-flex align-items-start gap-3 mb-3">
        @if ($etudiant)<x-avatar :user="$etudiant" />@endif
        <div class="min-w-0 flex-grow-1">
            <div class="fw-bold text-truncate">{{ $etudiant->name ?? __('Étudiant supprimé') }}</div>
            <div class="small text-muted text-truncate">{{ $etudiant?->email }}</div>
            @if ($etudiant?->telephone)<div class="small text-muted" dir="ltr" style="text-align: start">{{ $etudiant->telephone_affiche }}</div>@endif
        </div>
        <x-statut :statut="$candidature->statut" />
    </div>
    <div class="d-flex flex-wrap gap-2 mb-3">
        @if ($candidature->sans_compte)<span class="chip" title="{{ __('Candidature envoyée sans créer de compte : répondez par WhatsApp ou par email.') }}"><i class="bi bi-person-dash"></i>{{ __('Sans compte') }}</span>@endif
        <span class="chip chip-primary"><i class="bi bi-briefcase"></i>{{ \Illuminate\Support\Str::limit($candidature->offre->titre ?? '', 34) }}</span>
        @if ($etudiant?->niveau_etude)<span class="chip"><i class="bi bi-mortarboard"></i>{{ __($etudiant->niveau_etude) }}</span>@endif
        @if ($etudiant?->specialite)<span class="chip"><i class="bi bi-bookmark"></i>{{ __($etudiant->specialite) }}</span>@endif
    </div>
    <p class="small text-muted line-clamp-3 mb-3">{{ $candidature->lettre_motivation }}</p>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('fichiers.cv_candidature', $candidature->id) }}" target="_blank" class="btn btn-soft btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>CV</a>
        <button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#lettre{{ $candidature->id }}"><i class="bi bi-envelope-paper me-1"></i>{{ __('Lettre') }}</button>
        @if ($etudiant)
            @unless ($candidature->sans_compte)
                <a href="{{ route('messagerie.conversation', $etudiant->id) }}" class="btn btn-ghost btn-sm"><i class="bi bi-chat-dots me-1"></i>{{ __('Message') }}</a>
            @endunless
            @if ($candidature->sans_compte && $etudiant->email)
                <a href="mailto:{{ $etudiant->email }}?subject={{ rawurlencode(__('Votre candidature : :offre', ['offre' => $candidature->offre->titre ?? ''])) }}" class="btn btn-ghost btn-sm"><i class="bi bi-envelope me-1"></i>{{ __('Email') }}</a>
            @endif
            @if ($etudiant->telephone)
                <a href="{{ $etudiant->whatsappUrl(__('Bonjour :prenom, nous avons bien reçu votre candidature pour « :offre » sur UnivStage.', ['prenom' => $etudiant->prenom, 'offre' => $candidature->offre->titre ?? ''])) }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a>
            @endif
        @endif
    </div>
    <form method="POST" action="{{ route('entreprise.candidature.action', $candidature->id) }}" class="mt-auto pt-3 border-top d-flex gap-2">
        @csrf
        <button name="action" value="valider" class="btn btn-sm flex-fill {{ $candidature->statut === 'valider' ? 'btn-success' : 'btn-ghost' }}" title="{{ __('Accepter') }}"><i class="bi bi-check-lg me-1"></i><span class="d-none d-sm-inline">{{ __('Accepter') }}</span></button>
        <button name="action" value="entretien" class="btn btn-sm flex-fill {{ $candidature->statut === 'entretien' ? 'btn-info text-white' : 'btn-ghost' }}" title="{{ __('Entretien') }}"><i class="bi bi-calendar-event me-1"></i><span class="d-none d-sm-inline">{{ __('Entretien') }}</span></button>
        <button name="action" value="refuser" class="btn btn-sm flex-fill {{ $candidature->statut === 'refuser' ? 'btn-danger' : 'btn-ghost' }}" title="{{ __('Refuser') }}"><i class="bi bi-x-lg me-1"></i><span class="d-none d-sm-inline">{{ __('Refuser') }}</span></button>
    </form>
</div>

<div class="modal fade" id="lettre{{ $candidature->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Lettre de motivation') }} — {{ $etudiant->name ?? '' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Fermer') }}"></button>
            </div>
            <div class="modal-body" style="white-space: pre-line; line-height: 1.7">{{ $candidature->lettre_motivation }}</div>
        </div>
    </div>
</div>
