<!DOCTYPE html>
<html lang="fr">
<head>
    @include('partials.head')
</head>
<body>
@php
    $moi = auth()->user();
    $role = $moi->role ?? null;
    $nonLues = $moi ? $moi->unreadNotifications()->count() : 0;
    $dernieresNotifs = $moi ? $moi->notifications()->take(6)->get() : collect();
    $messagesNonLus = $moi ? \App\Models\Message::where('destinataire_id', $moi->id)->whereNull('lu_at')->count() : 0;
    $actif = fn (...$routes) => request()->routeIs(...$routes) ? 'active' : '';
@endphp

<nav class="navbar navbar-expand-lg us-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand us-brand" href="{{ route('accueil') }}">
            <span class="us-logo"><i class="bi bi-mortarboard-fill"></i></span>
            UnivStage
        </a>

        <div class="d-flex align-items-center gap-1 order-lg-last ms-auto ms-lg-3">
            <button type="button" class="btn btn-ghost btn-icon border-0" data-theme-toggle title="Changer de thème" aria-label="Changer de thème">
                <i class="bi bi-moon-stars theme-light"></i><i class="bi bi-sun theme-dark"></i>
            </button>

            @auth
                <a href="{{ route('messagerie.index') }}" class="btn btn-ghost btn-icon border-0 position-relative {{ $actif('messagerie.*') }}" title="Messagerie" aria-label="Messagerie{{ $messagesNonLus ? ' (' . $messagesNonLus . ' non lus)' : '' }}">
                    <i class="bi bi-chat-dots"></i>
                    @if ($messagesNonLus)<span class="notif-badge" style="background: var(--us-primary)">{{ $messagesNonLus > 9 ? '9+' : $messagesNonLus }}</span>@endif
                </a>

                {{-- Notifications --}}
                <div class="dropdown">
                    <button class="btn btn-ghost btn-icon border-0 position-relative" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications" aria-label="Notifications">
                        <i class="bi bi-bell"></i>
                        @if ($nonLues)<span class="notif-badge">{{ $nonLues > 9 ? '9+' : $nonLues }}</span>@endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notif-menu p-0">
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <strong>Notifications</strong>
                            @if ($nonLues)
                                <form method="POST" action="{{ route('notifications.tout_lire') }}">
                                    @csrf
                                    <button class="btn btn-link btn-sm p-0 text-decoration-none">Tout marquer comme lu</button>
                                </form>
                            @endif
                        </div>
                        <div class="p-1" style="max-height: 360px; overflow-y: auto;">
                            @forelse ($dernieresNotifs as $n)
                                <a href="{{ route('notifications.ouvrir', $n->id) }}" class="dropdown-item notif-item {{ $n->read_at ? '' : 'unread' }}">
                                    <span class="icon-box sm bg-soft-{{ $n->data['couleur'] ?? 'primary' }}"><i class="bi bi-{{ $n->data['icone'] ?? 'bell' }}"></i></span>
                                    <span class="min-w-0">
                                        <span class="d-block fw-semibold small">{{ $n->data['titre'] ?? '' }}</span>
                                        <span class="d-block small text-muted">{{ $n->data['message'] ?? '' }}</span>
                                        <span class="d-block text-muted" style="font-size:.72rem">{{ $n->created_at->diffForHumans() }}</span>
                                    </span>
                                </a>
                            @empty
                                <div class="text-center text-muted small py-4"><i class="bi bi-bell-slash d-block fs-4 mb-1"></i>Aucune notification</div>
                            @endforelse
                        </div>
                        <a href="{{ route('notifications.index') }}" class="d-block text-center small fw-semibold py-2 border-top text-decoration-none">Voir tout</a>
                    </div>
                </div>

                {{-- Menu utilisateur --}}
                <div class="dropdown">
                    <button class="btn btn-ghost border-0 d-flex align-items-center gap-2 px-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <x-avatar :user="$moi" size="sm" />
                        <span class="d-none d-xl-inline small fw-semibold text-truncate" style="max-width:140px">{{ $moi->nom_affiche }}</span>
                        <i class="bi bi-chevron-down small text-muted d-none d-xl-inline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2">
                            <div class="fw-semibold small">{{ $moi->nom_affiche }}</div>
                            <div class="text-muted" style="font-size:.78rem">{{ $moi->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        @if ($role === 'etudiant')
                            <li><a class="dropdown-item" href="{{ route('etudiant.profil') }}"><i class="bi bi-person"></i>Mon profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('etudiant.rapport') }}"><i class="bi bi-cloud-arrow-up"></i>Soumettre un rapport</a></li>
                            <li><a class="dropdown-item" href="{{ route('etudiant.rapports') }}"><i class="bi bi-file-earmark-text"></i>Mes rapports</a></li>
                            <li><a class="dropdown-item" href="{{ route('etudiant.profil.edit') }}"><i class="bi bi-gear"></i>Paramètres</a></li>
                        @elseif ($role === 'entreprise')
                            <li><a class="dropdown-item" href="{{ route('entreprise.profil') }}"><i class="bi bi-building"></i>Profil entreprise</a></li>
                            <li><a class="dropdown-item" href="{{ route('entreprises.show', $moi->id) }}"><i class="bi bi-globe2"></i>Ma page publique</a></li>
                            <li><a class="dropdown-item" href="{{ route('entreprise.profil.edit') }}"><i class="bi bi-gear"></i>Paramètres</a></li>
                        @elseif ($role === 'enseignant')
                            <li><a class="dropdown-item" href="{{ route('enseignant.profil') }}"><i class="bi bi-person"></i>Mon profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('enseignant.profil.edit') }}"><i class="bi bi-gear"></i>Paramètres</a></li>
                        @elseif ($role === 'admin')
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Administration</a></li>
                        @endif
                        <li><a class="dropdown-item" href="{{ route('notifications.index') }}"><i class="bi bi-bell"></i>Notifications</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right text-danger"></i>Déconnexion</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost border-0 d-none d-sm-inline-flex">Connexion</a>
                <a href="{{ route('register') }}" class="btn btn-primary d-none d-sm-inline-flex">Créer un compte</a>
            @endauth

            <button class="navbar-toggler border-0 shadow-none px-2" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal" aria-controls="navPrincipal" aria-expanded="false" aria-label="Menu">
                <i class="bi bi-list fs-3"></i>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navPrincipal">
            <ul class="navbar-nav ms-lg-4 gap-lg-1 py-3 py-lg-0">
                @if ($role === 'etudiant')
                    <li class="nav-item"><a class="nav-link {{ $actif('etudiant.trouver_stage', 'etudiant.offres.show') }}" href="{{ route('etudiant.trouver_stage') }}"><i class="bi bi-search me-1 d-lg-none"></i>Trouver un stage</a></li>
                    <li class="nav-item"><a class="nav-link {{ $actif('etudiant.candidatures') }}" href="{{ route('etudiant.candidatures') }}"><i class="bi bi-send me-1 d-lg-none"></i>Mes candidatures</a></li>
                    <li class="nav-item"><a class="nav-link {{ $actif('etudiant.favoris') }}" href="{{ route('etudiant.favoris') }}"><i class="bi bi-heart me-1 d-lg-none"></i>Favoris</a></li>
                    <li class="nav-item"><a class="nav-link {{ $actif('entreprises.*') }}" href="{{ route('entreprises.index') }}"><i class="bi bi-buildings me-1 d-lg-none"></i>Entreprises</a></li>
                @elseif ($role === 'entreprise')
                    <li class="nav-item"><a class="nav-link {{ $actif('entreprise.offres.*') }}" href="{{ route('entreprise.offres.index') }}"><i class="bi bi-grid me-1 d-lg-none"></i>Tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link {{ $actif('entreprise.candidatures*') }}" href="{{ route('entreprise.candidatures') }}"><i class="bi bi-people me-1 d-lg-none"></i>Candidatures</a></li>
                    <li class="nav-item"><a class="nav-link {{ $actif('offres.*') }}" href="{{ route('offres.index') }}"><i class="bi bi-briefcase me-1 d-lg-none"></i>Toutes les offres</a></li>
                @elseif ($role === 'enseignant')
                    <li class="nav-item"><a class="nav-link {{ $actif('enseignant.rapports.*') }}" href="{{ route('enseignant.rapports.index') }}"><i class="bi bi-journal-check me-1 d-lg-none"></i>Rapports à corriger</a></li>
                    <li class="nav-item"><a class="nav-link {{ $actif('offres.*') }}" href="{{ route('offres.index') }}"><i class="bi bi-briefcase me-1 d-lg-none"></i>Offres</a></li>
                    <li class="nav-item"><a class="nav-link {{ $actif('entreprises.*') }}" href="{{ route('entreprises.index') }}"><i class="bi bi-buildings me-1 d-lg-none"></i>Entreprises</a></li>
                @else
                    <li class="nav-item"><a class="nav-link {{ $actif('offres.*') }}" href="{{ route('offres.index') }}"><i class="bi bi-briefcase me-1 d-lg-none"></i>Offres de stage</a></li>
                    <li class="nav-item"><a class="nav-link {{ $actif('entreprises.*') }}" href="{{ route('entreprises.index') }}"><i class="bi bi-buildings me-1 d-lg-none"></i>Entreprises</a></li>
                    @if ($role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-1 d-lg-none"></i>Administration</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('accueil') }}#comment-ca-marche"><i class="bi bi-lightning me-1 d-lg-none"></i>Comment ça marche</a></li>
                        <li class="nav-item d-sm-none mt-2 d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-ghost">Connexion</a>
                            <a href="{{ route('register') }}" class="btn btn-primary">Créer un compte</a>
                        </li>
                    @endif
                @endif
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="us-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="us-brand text-decoration-none mb-3" href="{{ route('accueil') }}">
                    <span class="us-logo"><i class="bi bi-mortarboard-fill"></i></span> UnivStage
                </a>
                <p class="text-muted small mt-3 mb-0" style="max-width: 320px">La plateforme qui réunit étudiants, entreprises et enseignants pour trouver, suivre et valider les stages.</p>
            </div>
            <div class="col-6 col-lg-2 offset-lg-2">
                <h6>Étudiants</h6>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('offres.index') }}">Offres de stage</a></li>
                    <li><a href="{{ route('entreprises.index') }}">Entreprises</a></li>
                    <li><a href="{{ route('register') }}">Créer un compte</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Entreprises</h6>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('register') }}">Publier une offre</a></li>
                    <li><a href="{{ route('login') }}">Espace recruteur</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Plateforme</h6>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('accueil') }}#comment-ca-marche">Comment ça marche</a></li>
                    <li><a href="{{ route('login') }}">Connexion</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 small text-muted">
            <span>&copy; {{ date('Y') }} UnivStage. Tous droits réservés.</span>
            <span>Fait avec <i class="bi bi-heart-fill text-danger"></i> pour les étudiants</span>
        </div>
    </div>
</footer>

@include('partials.flash')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/univstage.js') }}?v=2"></script>
@stack('scripts')
</body>
</html>
