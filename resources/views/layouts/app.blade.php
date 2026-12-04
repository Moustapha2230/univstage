<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UnivStage</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-size: 1.5rem;
            color: #0d6efd !important;
        }
        .navbar-nav .nav-link {
            color: #0d6efd !important;
            font-weight: 500;
        }
        .dropdown-menu a.dropdown-item:hover {
            background-color: #e7f1ff;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('accueil') }}">UnivStage</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav gap-3">

                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('messagerie.index') }}">Messagerie</a></li>

                <!-- Menu Étudiant -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Étudiant
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('etudiant.trouver_stage') }}">Trouver un Stage</a></li>
                        <li><a class="dropdown-item" href="{{ route('etudiant.candidatures') }}">Mes Candidatures</a></li>
                        <li><a class="dropdown-item" href="{{ route('etudiant.rapport') }}">Soumettre un Rapport</a></li>
                        <li><a class="dropdown-item" href="{{ route('etudiant.rapports') }}">Mes Rapports</a></li>
                        <li><a class="dropdown-item" href="{{ route('etudiant.profil.edit') }}">Modifier le Profil</a></li>
                    </ul>
                </li>

                <!-- Menu Entreprise -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Entreprise
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('entreprise.offres.index') }}">Nos Offres</a></li>
                        @auth
                            @if(Auth::user()->role === 'entreprise')
                                <li><a class="dropdown-item" href="{{ route('entreprise.profil') }}">Mon Profil</a></li>
                            @endif
                        @endauth
                        <li><a class="dropdown-item" href="{{ route('entreprise.candidatures') }}">
                            Candidatures Reçues <span class="badge bg-secondary ms-2">{{ $candidatureCount ?? 0 }}</span>
                        </a></li>
                    </ul>
                </li>

                <!-- Menu Enseignant -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Enseignant
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('enseignant.rapports.index') }}">Rapports à Corriger</a></li>
                        <li><a class="dropdown-item" href="{{ route('enseignant.profil') }}">Mon Profil</a></li>
                    </ul>
                </li>

                <!-- Auth -->
                @guest
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Compte
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('login') }}">Connexion</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}">Inscription</a></li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>

<!-- Contenu principal -->
<main class="py-4">
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    &copy; 2024 UnivStage - Tous droits réservés.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


















