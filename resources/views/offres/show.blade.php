@extends('layouts.app')

@section('title', $offre->titre)

@section('content')
@php
    $moi = auth()->user();
    $estEtudiant = $moi && $moi->role === 'etudiant';
    $estProprietaire = $moi && $moi->id === $offre->entreprise_id;
    $debut = \Carbon\Carbon::parse($offre->date_debut);
    $fin = \Carbon\Carbon::parse($offre->date_fin);
    if ($estEtudiant) { $moi->load('favoris'); }
@endphp

<header class="page-header">
    <div class="container">
        <nav aria-label="{{ __('Fil d\'Ariane') }}">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('accueil') }}"><i class="bi bi-house"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ $estEtudiant ? route('etudiant.trouver_stage') : route('offres.index') }}">{{ __('Offres') }}</a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width: 260px">{{ $offre->titre }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row gap-3 align-items-md-center">
            @if ($offre->entreprise)<x-avatar :user="$offre->entreprise" size="lg" />@endif
            <div class="flex-grow-1 min-w-0">
                <h1 class="mb-1">{{ $offre->titre }}</h1>
                <div class="d-flex flex-wrap gap-2 align-items-center text-muted">
                    @if ($offre->entreprise)
                        <a href="{{ route('entreprises.show', $offre->entreprise->id) }}" class="fw-semibold text-decoration-none">{{ $offre->entreprise->nom_affiche }}</a>
                        <span>·</span>
                    @endif
                    <span><i class="bi bi-geo-alt me-1"></i>{{ __($offre->lieu) }}</span>
                    <span>·</span>
                    <span>{{ __('Publiée :temps', ['temps' => $offre->created_at?->diffForHumans()]) }}</span>
                </div>
            </div>
            <div class="d-flex gap-2">
                @if ($estEtudiant)
                    <form method="POST" action="{{ route('etudiant.favoris.basculer', $offre->id) }}" data-favori="toggle">
                        @csrf
                        <button type="submit" class="fav-btn {{ $moi->aEnFavori($offre) ? 'active' : '' }}" style="width:44px;height:44px" title="{{ __('Favori') }}">
                            <i class="bi bi-heart off"></i><i class="bi bi-heart-fill on"></i>
                        </button>
                    </form>
                    @unless ($dejaPostule)
                        <a href="#postuler" class="btn btn-primary"><i class="bi bi-send me-1"></i>{{ __('Postuler') }}</a>
                    @endunless
                @endif
                @if (!$moi && !$dejaPostule)
                    <a href="#postuler" class="btn btn-primary"><i class="bi bi-send me-1"></i>{{ __('Postuler') }}</a>
                @endif
                @if ($estProprietaire)
                    <a href="{{ route('entreprise.offres.edit', $offre->id) }}" class="btn btn-ghost"><i class="bi bi-pencil me-1"></i>{{ __('Modifier') }}</a>
                    <a href="{{ route('entreprise.candidatures.recues', $offre->id) }}" class="btn btn-primary"><i class="bi bi-people me-1"></i>{{ __('Candidatures') }}</a>
                @endif
            </div>
        </div>
    </div>
</header>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="row g-3 mb-4">
                @foreach ([
                    ['bookmark', 'Spécialité', __($offre->specialite ?? 'Non précisée'), 'primary'],
                    ['calendar-event', 'Début', $debut->translatedFormat('d M Y'), 'info'],
                    ['calendar-check', 'Fin', $fin->translatedFormat('d M Y'), 'success'],
                    ['hourglass-split', 'Durée', trans_choice(':count mois', $offre->duree_mois), 'warning'],
                ] as [$icone, $libelle, $valeur, $couleur])
                    <div class="col-6 col-md-3">
                        <div class="surface p-3 h-100">
                            <span class="icon-box sm bg-soft-{{ $couleur }} mb-2"><i class="bi bi-{{ $icone }}"></i></span>
                            <div class="small text-muted">{{ __($libelle) }}</div>
                            <div class="fw-semibold">{{ $valeur }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="surface p-4 p-md-5 mb-4">
                <h4 class="mb-3">{{ __('Description du stage') }}</h4>
                <div class="text-muted" style="white-space: pre-line; line-height: 1.75">{{ $offre->description }}</div>
            </div>

            {{-- Candidature --}}
            <div id="postuler" class="surface p-4 p-md-5" style="scroll-margin-top: 100px">
                @if ($estEtudiant && $dejaPostule)
                    <div class="d-flex gap-3 align-items-center">
                        <span class="icon-box bg-soft-success"><i class="bi bi-check2-circle"></i></span>
                        <div class="flex-grow-1">
                            <h5 class="mb-1">{{ __('Vous avez déjà postulé à cette offre') }}</h5>
                            <p class="text-muted mb-0">{{ __('Suivez l\'avancement de votre candidature depuis votre espace.') }}</p>
                        </div>
                        <a href="{{ route('etudiant.candidatures') }}" class="btn btn-soft">{{ __('Mes candidatures') }}</a>
                    </div>
                @elseif ($estEtudiant)
                    <h4 class="mb-1">{{ __('Postuler à cette offre') }}</h4>
                    <p class="text-muted mb-4">{{ __('Joignez votre CV et expliquez en quelques lignes pourquoi ce stage vous intéresse.') }}</p>
                    <form action="{{ route('etudiant.candidature.envoyer') }}" method="POST" enctype="multipart/form-data" data-loading>
                        @csrf
                        <input type="hidden" name="offre_id" value="{{ $offre->id }}">
                        @if ($moi->cv)
                            <div class="form-check surface p-3 ps-5 mb-3">
                                <input class="form-check-input" type="checkbox" name="utiliser_cv_profil" value="1" id="utiliser_cv_profil" checked
                                    onchange="document.getElementById('zoneCv').classList.toggle('d-none', this.checked); document.getElementById('champCv').required = !this.checked;">
                                <label class="form-check-label" for="utiliser_cv_profil">
                                    <span class="fw-semibold">{{ __('Utiliser le CV de mon profil') }}</span>
                                    <a href="{{ route('fichiers.cv_profil', $moi->id) }}" target="_blank" class="small ms-1">{{ __('Voir') }}</a>
                                </label>
                            </div>
                        @endif
                        <div class="mb-4 {{ $moi->cv ? 'd-none' : '' }}" id="zoneCv">
                            <label class="form-label">{{ __('CV (PDF, 2 Mo max)') }}</label>
                            <label class="dropzone d-block">
                                <input type="file" name="cv" id="champCv" accept=".pdf" {{ $moi->cv ? '' : 'required' }}>
                                <i class="bi bi-cloud-arrow-up fs-2 text-primary"></i>
                                <div class="fw-semibold mt-1" data-file-name>{{ __('Glissez votre CV ici ou cliquez pour choisir') }}</div>
                                <div class="small text-muted">{{ __('Format PDF uniquement') }}</div>
                            </label>
                        </div>
                        <div class="mb-4">
                            <label for="motivation" class="form-label">{{ __('Lettre de motivation') }}</label>
                            <textarea name="motivation" id="motivation" class="form-control" rows="6" placeholder="{{ __('Présentez-vous et expliquez votre motivation…') }}" required>{{ old('motivation') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-send me-2"></i>{{ __('Envoyer ma candidature') }}</button>
                    </form>
                @elseif (!$moi && (session('candidature_envoyee') || $dejaPostule))
                    <div class="text-center py-2">
                        <span class="icon-box bg-soft-success mb-3"><i class="bi bi-check2-circle"></i></span>
                        <h4 class="mb-2">{{ session('candidature_envoyee') ? __('Candidature envoyée !') : __('Vous avez déjà postulé à cette offre') }}</h4>
                        <p class="text-muted mx-auto" style="max-width: 520px">{{ __('L\'entreprise a reçu votre CV et votre lettre. Elle vous contactera par WhatsApp ou par email.') }}</p>
                        <div class="surface p-3 mx-auto text-start" style="max-width: 520px">
                            <div class="fw-semibold mb-1"><i class="bi bi-bell me-1 text-primary"></i>{{ __('Suivez votre candidature') }}</div>
                            <p class="small text-muted mb-3">{{ __('Créez un compte gratuit en une minute : vous verrez quand l\'entreprise accepte votre candidature ou demande un entretien. Vos candidatures envoyées depuis ce navigateur y seront ajoutées automatiquement.') }}</p>
                            <a href="{{ route('register', ['role' => 'etudiant']) }}" class="btn btn-primary w-100">{{ __('Créer mon compte') }}</a>
                        </div>
                    </div>
                @elseif (!$moi)
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-1">
                        <h4 class="mb-0">{{ __('Postuler à cette offre') }}</h4>
                        <span class="small text-muted">{{ __('Déjà inscrit ?') }} <a href="{{ route('login') }}">{{ __('Connexion') }}</a></span>
                    </div>
                    <p class="text-muted mb-4">{{ __('Pas besoin de compte : laissez vos coordonnées, votre CV et quelques lignes de motivation.') }}</p>
                    <form action="{{ route('offres.postuler', $offre->id) }}" method="POST" enctype="multipart/form-data" data-loading>
                        @csrf
                        {{-- Piège à robots : invisible pour les humains --}}
                        <div class="d-none" aria-hidden="true"><input type="text" name="site_web" tabindex="-1" autocomplete="off"></div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="c_prenom" class="form-label">{{ __('Prénom') }}</label>
                                <input type="text" id="c_prenom" name="prenom" value="{{ old('prenom') }}" class="form-control @error('prenom') is-invalid @enderror" required maxlength="100" autocomplete="given-name">
                            </div>
                            <div class="col-md-6">
                                <label for="c_nom" class="form-label">{{ __('Nom') }}</label>
                                <input type="text" id="c_nom" name="nom" value="{{ old('nom') }}" class="form-control @error('nom') is-invalid @enderror" required maxlength="100" autocomplete="family-name">
                            </div>
                            <div class="col-md-6">
                                <label for="c_telephone" class="form-label">{{ __('Numéro WhatsApp') }}</label>
                                <div class="input-group" dir="ltr">
                                    <span class="input-group-text"><i class="bi bi-whatsapp text-success me-1"></i>+222</span>
                                    <input type="tel" id="c_telephone" name="telephone" inputmode="tel" value="{{ old('telephone') }}" class="form-control @error('telephone') is-invalid @enderror" placeholder="36 12 34 56" required autocomplete="tel-national">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="c_email" class="form-label">{{ __('Email') }} <span class="text-muted small">({{ __('facultatif') }})</span></label>
                                <input type="email" id="c_email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('CV (PDF, 2 Mo max)') }}</label>
                            <label class="dropzone d-block">
                                <input type="file" name="cv" accept=".pdf" required>
                                <i class="bi bi-cloud-arrow-up fs-2 text-primary"></i>
                                <div class="fw-semibold mt-1" data-file-name>{{ __('Glissez votre CV ici ou cliquez pour choisir') }}</div>
                                <div class="small text-muted">{{ __('Format PDF uniquement') }}</div>
                            </label>
                        </div>
                        <div class="mb-4">
                            <label for="motivation" class="form-label">{{ __('Lettre de motivation') }}</label>
                            <textarea name="motivation" id="motivation" class="form-control" rows="6" maxlength="5000" placeholder="{{ __('Présentez-vous et expliquez votre motivation…') }}" required>{{ old('motivation') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-send me-2"></i>{{ __('Envoyer ma candidature') }}</button>
                        <p class="small text-muted text-center mt-3 mb-0"><i class="bi bi-shield-lock me-1"></i>{{ __('Votre CV n\'est visible que par l\'entreprise qui publie cette offre.') }}</p>
                    </form>
                @else
                    <div class="d-flex gap-3 align-items-center text-muted">
                        <i class="bi bi-info-circle fs-4"></i>
                        <span>{{ __('Seuls les comptes étudiants peuvent postuler aux offres.') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <aside class="col-lg-4">
            @if ($offre->entreprise)
                @php $e = $offre->entreprise; @endphp
                <div class="surface p-4 mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <x-avatar :user="$e" size="lg" />
                        <div class="min-w-0">
                            <h5 class="mb-0 text-truncate">{{ $e->nom_affiche }}</h5>
                            <span class="small text-muted">{{ __($e->domaine_travail ?? 'Entreprise') }}</span>
                        </div>
                    </div>
                    <ul class="list-unstyled d-grid gap-2 small mb-4">
                        @if ($e->adresse)<li><i class="bi bi-geo-alt me-2 text-muted"></i>{{ __($e->adresse) }}</li>@endif
                        <li class="text-truncate"><i class="bi bi-envelope me-2 text-muted"></i>{{ $e->email }}</li>
                        @if ($e->telephone)<li><i class="bi bi-telephone me-2 text-muted"></i><span dir="ltr">{{ $e->telephone_affiche }}</span></li>@endif
                        <li><i class="bi bi-people me-2 text-muted"></i>{{ trans_choice(':count candidature pour cette offre|:count candidatures pour cette offre', $offre->candidatures_count) }}</li>
                    </ul>
                    <div class="d-grid gap-2">
                        @if ($e->telephone && !$estProprietaire)
                            <a href="{{ $e->whatsappUrl(__('Bonjour, je suis intéressé(e) par votre offre « :offre » vue sur UnivStage.', ['offre' => $offre->titre])) }}" target="_blank" rel="noopener" class="btn btn-whatsapp"><i class="bi bi-whatsapp me-1"></i>{{ __('Contacter sur WhatsApp') }}</a>
                        @endif
                        <a href="{{ route('entreprises.show', $e->id) }}" class="btn btn-ghost">{{ __('Voir l\'entreprise') }}</a>
                        @auth
                            @unless ($estProprietaire)
                                <a href="{{ route('messagerie.conversation', $e->id) }}" class="btn btn-soft"><i class="bi bi-chat-dots me-1"></i>{{ __('Envoyer un message') }}</a>
                            @endunless
                        @endauth
                    </div>
                </div>
            @endif

            @if ($similaires->isNotEmpty())
                <h6 class="text-muted text-uppercase small fw-bold mb-3" style="letter-spacing:.08em">{{ __('Offres similaires') }}</h6>
                <div class="d-grid gap-3">
                    @foreach ($similaires as $s)
                        <a href="{{ $estEtudiant ? route('etudiant.offres.show', $s->id) : route('offres.show', $s->id) }}" class="card card-hover p-3 text-decoration-none d-flex flex-row gap-3 align-items-center">
                            @if ($s->entreprise)<x-avatar :user="$s->entreprise" size="sm" />@endif
                            <span class="min-w-0">
                                <span class="d-block fw-semibold text-body text-truncate">{{ $s->titre }}</span>
                                <span class="small text-muted">{{ $s->entreprise->nom_affiche ?? '' }} · {{ __($s->lieu) }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
