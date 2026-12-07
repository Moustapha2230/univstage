{{-- Liste d'offres avec filtres. Variables : $offres (paginator), $specialites, $lieux, $action, $postulees (optionnel) --}}
@php
    $postulees = collect($postulees ?? []);
    $filtresActifs = collect(request()->only('q', 'specialite', 'lieu', 'duree'))->filter()->count();
@endphp
<div class="container pb-4">
    <div class="row g-4">
        {{-- Filtres --}}
        <aside class="col-lg-3">
            <button class="btn btn-ghost w-100 d-lg-none mb-2 d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#panneauFiltres" aria-expanded="false">
                <span><i class="bi bi-sliders me-2"></i>Filtres @if($filtresActifs)<span class="badge bg-primary rounded-pill ms-1">{{ $filtresActifs }}</span>@endif</span>
                <i class="bi bi-chevron-down"></i>
            </button>
            <form method="GET" action="{{ $action }}" id="panneauFiltres" class="surface p-4 filters collapse d-lg-block">
                <div class="filter-group">
                    <div class="filter-title">{{ __('Mot-clé') }}</div>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Titre, entreprise…') }}">
                    </div>
                </div>
                <div class="filter-group">
                    <div class="filter-title">{{ __('Spécialité') }}</div>
                    <select name="specialite" class="form-select">
                        <option value="">{{ __('Toutes') }}</option>
                        @foreach ($specialites as $spec)
                            <option value="{{ $spec }}" @selected(request('specialite') == $spec)>{{ __($spec) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <div class="filter-title">{{ __('Ville') }}</div>
                    <select name="lieu" class="form-select">
                        <option value="">{{ __('Toutes') }}</option>
                        @foreach ($lieux as $lieu)
                            <option value="{{ $lieu }}" @selected(request('lieu') == $lieu)>{{ __($lieu) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <div class="filter-title">{{ __('Durée') }}</div>
                    <input class="pill-radio" type="radio" name="duree" id="duree-toutes" value="" @checked(!request('duree'))>
                    <label class="pill-label" for="duree-toutes">{{ __('Toutes') }}</label>
                    @foreach (\App\Models\Offre::DUREES as $cle => $libelle)
                        <input class="pill-radio" type="radio" name="duree" id="duree-{{ $cle }}" value="{{ $cle }}" @checked(request('duree') === $cle)>
                        <label class="pill-label" for="duree-{{ $cle }}">{{ __($libelle) }}</label>
                    @endforeach
                </div>
                <input type="hidden" name="tri" value="{{ request('tri') }}">
                <div class="filter-group d-grid gap-2">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>{{ __('Appliquer') }}</button>
                    @if ($filtresActifs)
                        <a href="{{ $action }}" class="btn btn-ghost">{{ __('Réinitialiser') }}</a>
                    @endif
                </div>
            </form>
        </aside>

        {{-- Résultats --}}
        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="text-muted">
                    {!! trans_choice(':count offre trouvée|:count offres trouvées', $offres->total(), ['count' => '<strong class="text-body">' . $offres->total() . '</strong>']) !!}
                    @if (request('q')) pour « <strong class="text-body">{{ request('q') }}</strong> »@endif
                </div>
                <div class="dropdown">
                    <button class="btn btn-ghost btn-sm" data-bs-toggle="dropdown"><i class="bi bi-sort-down me-1"></i>{{ request('tri') === 'debut' ? __('Début le plus proche') : __('Plus récentes') }}</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['tri' => null, 'page' => null]) }}">{{ __('Plus récentes') }}</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['tri' => 'debut', 'page' => null]) }}">{{ __('Début le plus proche') }}</a></li>
                    </ul>
                </div>
            </div>

            @if ($filtresActifs)
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach (['q' => 'search', 'specialite' => 'bookmark', 'lieu' => 'geo-alt', 'duree' => 'hourglass-split'] as $cle => $icone)
                        @if (request($cle))
                            <a href="{{ request()->fullUrlWithQuery([$cle => null, 'page' => null]) }}" class="chip chip-primary text-decoration-none">
                                <i class="bi bi-{{ $icone }}"></i>{{ $cle === 'duree' ? __(\App\Models\Offre::DUREES[request('duree')] ?? '') : __(request($cle)) }}<i class="bi bi-x-lg ms-1"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif

            @if ($offres->isEmpty())
                <x-empty icone="search" :titre="__('Aucune offre ne correspond')" :texte="__('Essayez d\'élargir votre recherche ou de retirer un filtre.')">
                    <a href="{{ $action }}" class="btn btn-soft">{{ __('Voir toutes les offres') }}</a>
                </x-empty>
            @else
                <div class="row g-4">
                    @foreach ($offres as $offre)
                        <div class="col-md-6 col-xxl-4">
                            <x-offre-card :offre="$offre" :postulee="$postulees->contains($offre->id)"
                                :lien="($lienEtudiant ?? false) ? route('etudiant.offres.show', $offre->id) : null" />
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 d-flex justify-content-center">{{ $offres->links() }}</div>
            @endif
        </div>
    </div>
</div>
