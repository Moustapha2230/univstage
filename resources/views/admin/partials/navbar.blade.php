<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Bouton pour cacher/afficher le menu -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- Menu de droite -->
    <ul class="navbar-nav ms-auto">
        <!-- Déconnexion ou autres icônes ici -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </li>
    </ul>
</nav>
