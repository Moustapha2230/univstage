@props(['offre', 'lien' => null, 'postulee' => false, 'retirerFavori' => false])
@php
    $user = auth()->user();
    $estEtudiant = $user && $user->role === 'etudiant';
    $lien = $lien ?? route('offres.show', $offre->id);
@endphp
<article class="card card-hover offre-card">
    <div class="d-flex align-items-start gap-3 mb-3">
        @if ($offre->entreprise)
            <x-avatar :user="$offre->entreprise" />
        @endif
        <div class="min-w-0 flex-grow-1">
            <a href="{{ $lien }}" class="titre line-clamp-2">{{ $offre->titre }}</a>
            @if ($offre->entreprise)
                <a href="{{ route('entreprises.show', $offre->entreprise->id) }}" class="on-top small text-muted text-decoration-none">{{ $offre->entreprise->nom_affiche }}</a>
            @endif
        </div>
        @if ($estEtudiant)
            <form method="POST" action="{{ route('etudiant.favoris.basculer', $offre->id) }}" class="on-top" data-favori="{{ $retirerFavori ? 'remove' : 'toggle' }}">
                @csrf
                @php $fav = $user->relationLoaded('favoris') ? $user->aEnFavori($offre) : $retirerFavori; @endphp
                <button type="submit" class="fav-btn {{ $fav ? 'active' : '' }}" title="{{ $fav ? __('Retirer des favoris') : __('Ajouter aux favoris') }}">
                    <i class="bi bi-heart off"></i><i class="bi bi-heart-fill on"></i>
                </button>
            </form>
        @endif
    </div>
    <p class="text-muted small line-clamp-2 mb-3">{{ \Illuminate\Support\Str::limit(strip_tags($offre->description), 140) }}</p>
    <div class="meta mb-1">
        @if ($offre->est_nouvelle)<span class="chip chip-new"><i class="bi bi-stars"></i> {{ __('Nouveau') }}</span>@endif
        @if ($offre->specialite)<span class="chip chip-primary"><i class="bi bi-bookmark"></i>{{ __($offre->specialite) }}</span>@endif
        <span class="chip"><i class="bi bi-geo-alt"></i>{{ __($offre->lieu) }}</span>
        @if ($offre->duree_mois)<span class="chip"><i class="bi bi-hourglass-split"></i>{{ trans_choice(':count mois', $offre->duree_mois) }}</span>@endif
    </div>
    <div class="footer">
        <span class="small text-muted"><i class="bi bi-calendar3 me-1"></i>{{ __('Début :date', ['date' => \Carbon\Carbon::parse($offre->date_debut)->translatedFormat('d M Y')]) }}</span>
        @if ($postulee)
            <span class="status bg-soft-success">{{ __('Postulé') }}</span>
        @elseif (isset($offre->candidatures_count))
            <span class="small text-muted"><i class="bi bi-people me-1"></i>{{ trans_choice(':count candidat|:count candidats', $offre->candidatures_count) }}</span>
        @endif
    </div>
</article>
