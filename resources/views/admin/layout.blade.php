<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UnivStage Admin</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding-top: 30px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #1abc9c;
            border-radius: 5px;
        }

        .content {
            flex: 1;
            padding: 20px;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

<!-- Barre latérale -->
<nav class="sidebar d-flex flex-column p-3">
    <h4 class="text-white mb-4 text-center">UnivStage Admin</h4>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.utilisateurs') }}" class="nav-link text-white">
                <i class="bi bi-people-fill me-2"></i> Utilisateurs
            </a>
        </li>
        <li>
            <a href="{{ route('admin.offres') }}" class="nav-link text-white">
                <i class="bi bi-briefcase-fill me-2"></i> Offres de Stage
            </a>
        </li>
        <li>
            <a href="{{ route('admin.stats.globales') }}" class="nav-link text-white">
                <i class="bi bi-bar-chart-line me-2"></i> Statistiques
            </a>
        </li>
    </ul>

    <!-- Bouton de déconnexion POST -->
    <hr>
    <div class="text-center mt-auto">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm w-100">Déconnexion</button>
        </form>
    </div>
</nav>

<!-- Contenu principal -->
<main class="content">
    @yield('content')
</main>

<!-- Scripts Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Scripts supplémentaires -->
@yield('scripts')

</body>
</html>



