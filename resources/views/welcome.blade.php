@extends('layouts.app')

@section('title', __('Trouvez le stage qui lance votre carrière'))

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow mb-4"><span class="dot">{{ __('Nouveau') }}</span> {{ trans_choice(':count offre de stage disponible|:count offres de stage disponibles', $stats['offres']) }}</span>
                <h1 class="mb-4">{{ __('Trouvez le stage qui') }} <span class="text-gradient">{{ __('lance votre carrière') }}</span>.</h1>
                <p class="lead mb-4">{{ __('UnivStage met en relation étudiants et entreprises : cherchez une offre, postulez en deux clics et suivez vos candidatures au même endroit.') }}</p>

                <form action="{{ route('offres.index') }}" method="GET" class="search-panel d-flex flex-column flex-md-row gap-1">
                    <div class="input-icon flex-grow-1">
                        <i class="bi bi-search"></i>
                        <input type="text" name="q" class="form-control form-control-lg" placeholder="{{ __('Poste, compétence, entreprise…') }}" aria-label="{{ __('Recherche') }}">
                    </div>
                    <div class="divider d-none d-md-block"></div>
                    <div class="input-icon" style="min-width: 190px">
                        <i class="bi bi-geo-alt"></i>
                        <select name="lieu" class="form-select form-select-lg" aria-label="{{ __('Ville') }}">
                            <option value="">{{ __('Toutes les villes') }}</option>
                            @foreach ($lieux as $lieu)
                                <option value="{{ $lieu }}">{{ __($lieu) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary btn-lg px-4" type="submit">{{ __('Rechercher') }}</button>
                </form>

                @if ($specialites->isNotEmpty())
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-4">
                        <span class="small text-muted me-1">{{ __('Populaire :') }}</span>
                        @foreach ($specialites->take(5) as $s)
                            <a href="{{ route('offres.index', ['specialite' => $s->specialite]) }}" class="chip text-decoration-none">{{ __($s->specialite) }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-visual">
                    <div class="hero-blob">
                        <img src="{{ asset('images/univstageimage3.jpg') }}" alt="" loading="lazy">
                    </div>
                    <div class="hero-card" style="top: 2%; left: -6%;">
                        <span class="icon-box sm bg-soft-success"><i class="bi bi-check2-circle"></i></span>
                        <div>
                            <div class="small fw-bold">{{ __('Candidature acceptée') }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ __('il y a 2 minutes') }}</div>
                        </div>
                    </div>
                    <div class="hero-card" style="bottom: 16%; right: -4%; animation-delay: -2s;">
                        <span class="icon-box sm bg-soft-primary"><i class="bi bi-briefcase"></i></span>
                        <div>
                            <div class="small fw-bold">{{ trans_choice(':count entreprise|:count entreprises', $stats['entreprises']) }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ __('recrutent des stagiaires') }}</div>
                        </div>
                    </div>
                    <div class="hero-card" style="bottom: 0; left: 4%; animation-delay: -4s;">
                        <span class="icon-box sm bg-soft-warning"><i class="bi bi-calendar-event"></i></span>
                        <div>
                            <div class="small fw-bold">{{ __('Entretien demandé') }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ __('jeudi à 10 h') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chiffres --}}
        <div class="row g-3 mt-5">
            @foreach ([
                ['briefcase', $stats['offres'], 'Offres publiées'],
                ['buildings', $stats['entreprises'], 'Entreprises partenaires'],
                ['mortarboard', $stats['etudiants'], 'Étudiants inscrits'],
                ['send-check', $stats['candidatures'], 'Candidatures envoyées'],
            ] as [$icone, $valeur, $libelle])
                <div class="col-6 col-lg-3">
                    <div class="surface p-3 p-md-4 h-100 reveal">
                        <i class="bi bi-{{ $icone }} text-primary fs-4"></i>
                        <div class="stat-number mt-2">{{ $valeur }}</div>
                        <div class="text-muted small mt-1">{{ __($libelle) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- DERNIÈRES OFFRES --}}
<section class="section">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <div class="section-kicker mb-2">{{ __('Offres récentes') }}</div>
                <h2 class="section-title mb-0">{{ __('Les dernières opportunités') }}</h2>
            </div>
            <a href="{{ route('offres.index') }}" class="btn btn-soft">{{ __('Voir toutes les offres') }} <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        @if ($offres->isEmpty())
            <x-empty icone="briefcase" :titre="__('Aucune offre pour le moment')" :texte="__('Les entreprises publieront bientôt leurs premières offres de stage.')" />
        @else
            <div class="row g-4">
                @foreach ($offres as $offre)
                    <div class="col-md-6 col-lg-4 reveal">
                        <x-offre-card :offre="$offre" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- SPÉCIALITÉS --}}
@if ($specialites->isNotEmpty())
<section class="section pt-0">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-kicker mb-2">{{ __('Explorer') }}</div>
            <h2 class="section-title">{{ __('Parcourir par spécialité') }}</h2>
        </div>
        @php
            $icones = ['Informatique' => 'code-slash', 'IA & Data Science' => 'cpu', 'Marketing' => 'megaphone', 'Finance' => 'graph-up-arrow',
                'Design' => 'palette', 'Génie Civil' => 'bricks', 'Logistique' => 'truck', 'Électronique' => 'motherboard',
                'Communication' => 'chat-quote', 'Ressources Humaines' => 'people', 'Droit' => 'bank'];
            $couleurs = ['primary', 'info', 'warning', 'success', 'danger', 'primary', 'info', 'warning'];
        @endphp
        <div class="row g-3">
            @foreach ($specialites as $i => $s)
                <div class="col-6 col-md-4 col-lg-3 reveal">
                    <a href="{{ route('offres.index', ['specialite' => $s->specialite]) }}" class="card card-hover p-3 d-flex flex-row align-items-center gap-3 text-decoration-none h-100">
                        <span class="icon-box bg-soft-{{ $couleurs[$i % 8] }}"><i class="bi bi-{{ $icones[$s->specialite] ?? 'bookmark' }}"></i></span>
                        <span class="min-w-0">
                            <span class="d-block fw-semibold text-body text-truncate">{{ __($s->specialite) }}</span>
                            <span class="small text-muted">{{ trans_choice(':count offre|:count offres', $s->total) }}</span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- COMMENT ÇA MARCHE --}}
<section class="section" id="comment-ca-marche" style="background: var(--us-surface); border-block: 1px solid var(--us-border);">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-kicker mb-2">{{ __('Comment ça marche') }}</div>
            <h2 class="section-title">{{ __('Une plateforme, deux espaces') }}</h2>
            <p class="text-muted mx-auto" style="max-width: 560px">{{ __('Étudiants et recruteurs ont chacun leur espace, pensé pour aller à l\'essentiel.') }}</p>
        </div>
        <div class="row g-4">
            @foreach ([
                ['mortarboard', 'primary', 'Étudiants', ['Recherchez et filtrez les offres', 'Postulez avec votre CV en PDF', 'Suivez vos candidatures en temps réel', 'Gardez vos offres favorites'], route('register'), 'Je cherche un stage'],
                ['buildings', 'info', 'Entreprises', ['Publiez vos offres en quelques minutes', 'Recevez et triez les candidatures', 'Acceptez, refusez ou proposez un entretien', 'Échangez par messagerie'], route('register'), 'Je recrute'],
            ] as [$icone, $couleur, $titre, $points, $lien, $cta])
                <div class="col-md-6 reveal">
                    <div class="card h-100 p-4">
                        <span class="icon-box bg-soft-{{ $couleur }} mb-3"><i class="bi bi-{{ $icone }}"></i></span>
                        <h4 class="mb-3">{{ __($titre) }}</h4>
                        <ul class="list-unstyled d-grid gap-2 mb-4">
                            @foreach ($points as $point)
                                <li class="d-flex gap-2"><i class="bi bi-check-circle-fill text-primary"></i><span class="text-muted">{{ __($point) }}</span></li>
                            @endforeach
                        </ul>
                        <a href="{{ $lien }}" class="btn btn-ghost mt-auto">{{ __($cta) }} <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ENTREPRISES --}}
@if ($entreprises->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <div class="section-kicker mb-2">{{ __('Ils recrutent') }}</div>
                <h2 class="section-title mb-0">{{ __('Entreprises à la une') }}</h2>
            </div>
            <a href="{{ route('entreprises.index') }}" class="btn btn-soft">{{ __('Toutes les entreprises') }} <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-3">
            @foreach ($entreprises as $entreprise)
                <div class="col-6 col-md-4 col-lg-3 reveal">
                    <a href="{{ route('entreprises.show', $entreprise->id) }}" class="card card-hover p-3 text-decoration-none h-100 d-flex flex-row align-items-center gap-3">
                        <x-avatar :user="$entreprise" />
                        <span class="min-w-0">
                            <span class="d-block fw-semibold text-body text-truncate">{{ $entreprise->nom_affiche }}</span>
                            <span class="small text-muted">{{ trans_choice(':count offre|:count offres', $entreprise->offres_count) }}</span>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
@guest
<section class="section pt-0">
    <div class="container">
        <div class="cta-band reveal">
            <div class="row align-items-center g-4 position-relative">
                <div class="col-lg-8">
                    <h2 class="text-white mb-2">{{ __('Prêt à décrocher votre prochain stage ?') }}</h2>
                    <p class="mb-0 opacity-75">{{ __('Créez votre compte gratuitement et commencez à postuler dès aujourd\'hui.') }}</p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-bold">{{ __('Créer un compte') }}</a>
                    <a href="{{ route('offres.index') }}" class="btn btn-lg text-white border border-light border-opacity-50">{{ __('Voir les offres') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endguest

@endsection
