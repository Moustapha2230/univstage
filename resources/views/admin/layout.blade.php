<!DOCTYPE html>
<html lang="fr">
<head>
    @include('partials.head')
</head>
<body>
@php $lien = fn ($r) => request()->routeIs($r) ? 'active' : ''; @endphp
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="us-brand text-decoration-none mb-4 px-2" href="{{ route('admin.dashboard') }}">
            <span class="us-logo"><i class="bi bi-mortarboard-fill"></i></span> UnivStage
        </a>
        <div class="nav-section">Pilotage</div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ $lien('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i>Tableau de bord</a>
            <a href="{{ route('admin.stats.globales') }}" class="nav-link {{ $lien('admin.stats.*') }}"><i class="bi bi-bar-chart-line"></i>Statistiques</a>
        </nav>
        <div class="nav-section">Gestion</div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.utilisateurs') }}" class="nav-link {{ $lien('admin.utilisateur*') }}"><i class="bi bi-people"></i>Utilisateurs</a>
            @php $aValider = \App\Models\Utilisateur::where('role', 'entreprise')->whereNull('valide_at')->count(); @endphp
            @if ($aValider)
                <a href="{{ route('admin.utilisateurs', ['statut' => 'attente']) }}" class="nav-link {{ request('statut') === 'attente' ? 'active' : '' }}"><i class="bi bi-hourglass-split"></i>À valider <span class="badge rounded-pill text-bg-warning ms-auto">{{ $aValider }}</span></a>
            @endif
            <a href="{{ route('admin.offres') }}" class="nav-link {{ $lien('admin.offres') }}"><i class="bi bi-briefcase"></i>Offres de stage</a>
            <a href="{{ route('entreprises.index') }}" class="nav-link"><i class="bi bi-buildings"></i>Entreprises</a>
        </nav>
        <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
            <a href="{{ route('accueil') }}" class="nav-link"><i class="bi bi-box-arrow-up-right"></i>Voir le site</a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start"><i class="bi bi-box-arrow-right"></i>Déconnexion</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-ghost btn-icon d-lg-none" data-sidebar-toggle aria-label="Menu"><i class="bi bi-list"></i></button>
            <div class="fw-semibold">@yield('titre', 'Administration')</div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <button type="button" class="btn btn-ghost btn-icon border-0" data-theme-toggle aria-label="Changer de thème">
                    <i class="bi bi-moon-stars theme-light"></i><i class="bi bi-sun theme-dark"></i>
                </button>
                @auth
                    <x-avatar :user="auth()->user()" size="sm" />
                    <span class="small fw-semibold d-none d-sm-inline">{{ auth()->user()->name }}</span>
                @endauth
            </div>
        </header>
        <main class="admin-content">
            @yield('content')
        </main>
    </div>
</div>

@include('partials.flash')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/univstage.js') }}?v=2"></script>
@yield('scripts')
</body>
</html>
