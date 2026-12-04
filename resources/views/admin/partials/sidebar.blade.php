<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Logo -->
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light">UnivStage Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Utilisateurs -->
                <li class="nav-item">
                    <a href="{{ route('admin.utilisateurs') }}" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Utilisateurs</p>
                    </a>
                </li>

                <!-- Offres de Stage -->
                <li class="nav-item">
                    <a href="{{ route('admin.offres') }}" class="nav-link">
                        <i class="nav-icon fas fa-briefcase"></i>
                        <p>Offres de Stage</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>

