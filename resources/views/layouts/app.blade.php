<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'YAMS Support') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e2a3a;
            --sidebar-hover: rgba(255, 255, 255, .08);
            --sidebar-active: #2563eb;
            --stat-icon-bg: #eef2ff;
        }
        body { background-color: #f4f6f9; }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            position: sticky;
            top: 0;
        }
        .sidebar .brand {
            color: #fff;
            font-weight: 600;
            font-size: 1.05rem;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, .75);
            border-radius: .5rem;
            padding: .6rem .9rem;
            margin-bottom: .2rem;
            display: flex;
            align-items: center;
            gap: .65rem;
            font-size: .925rem;
        }
        .sidebar .nav-link i { font-size: 1.05rem; }
        .sidebar .nav-link:hover { background-color: var(--sidebar-hover); color: #fff; }
        .sidebar .nav-link.active { background-color: var(--sidebar-active); color: #fff; }
        .topbar { background-color: #fff; border-bottom: 1px solid #e5e7eb; }
        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: var(--stat-icon-bg);
        }
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: -100%;
                z-index: 1045;
                transition: left .2s ease-in-out;
            }
            .sidebar.show { left: 0; }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .4);
                z-index: 1040;
            }
            .sidebar-backdrop.show { display: block; }
        }
    </style>
</head>
<body>

@auth
    <div class="d-flex">
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <aside class="sidebar d-flex flex-column p-3" id="sidebar">
            <a href="{{ url('/') }}" class="brand text-decoration-none d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-headset fs-4"></i>
                <span>YAMS Support</span>
            </a>

            <ul class="nav nav-pills flex-column mb-auto">
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.tickets.index') }}" class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                            <i class="bi bi-ticket-perforated"></i> Tickets
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i> Clients
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.agents.index') }}" class="nav-link {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}">
                            <i class="bi bi-person-badge"></i> Agents
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                            <i class="bi bi-gear"></i> Services
                        </a>
                    </li>
                @elseif(auth()->user()->role === 'agent')
                    <li class="nav-item">
                        <a href="{{ route('agent.dashboard') }}" class="nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('agent.tickets.index') }}" class="nav-link {{ request()->routeIs('agent.tickets.*') ? 'active' : '' }}">
                            <i class="bi bi-ticket-perforated"></i> Tickets
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('client.tickets.index') }}" class="nav-link {{ request()->routeIs('client.tickets.*') ? 'active' : '' }}">
                            <i class="bi bi-ticket-perforated"></i> Mes tickets
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('tickets.create') }}" class="nav-link {{ request()->routeIs('tickets.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle"></i> Nouveau ticket
                        </a>
                    </li>
                @endif
            </ul>

            <hr class="text-white-50">
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Mon profil
            </a>
        </aside>

        <div class="flex-grow-1" style="min-width: 0;">
            <nav class="topbar navbar navbar-expand px-3 py-2">
                <button class="btn btn-outline-secondary d-lg-none me-2" id="sidebarToggle" type="button" aria-label="Ouvrir le menu">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <!-- Notifications -->
                    <div class="dropdown">
                        <button class="btn btn-light position-relative" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            @if(auth()->user()->unreadNotifications->count())
                                <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 320px;" aria-labelledby="notifDropdown">
                            @forelse(auth()->user()->unreadNotifications as $notif)
                                <li>
                                    <a class="dropdown-item small text-wrap" href="#">
                                        <span class="text-muted">[{{ $notif->created_at->diffForHumans() }}]</span>
                                        {{ $notif->data['subject'] ?? 'Nouveau ticket' }}
                                        ({{ $notif->data['service'] ?? '' }})
                                    </a>
                                </li>
                            @empty
                                <li><span class="dropdown-item text-muted">Aucune notification</span></li>
                            @endforelse

                            @if(auth()->user()->unreadNotifications->count())
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('notifications.read') }}" method="POST" class="px-3">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                                            <i class="bi bi-check2-all"></i> Tout marquer comme lu
                                        </button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Utilisateur -->
                    <div class="dropdown">
                        <button class="btn btn-light d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-5"></i>
                            <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Mon profil</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <main class="container-fluid py-4 px-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
@else
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <i class="bi bi-headset"></i> YAMS Support
        </a>
        <div class="ms-auto">
            <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Connexion</a>
        </div>
    </nav>
    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
@endauth

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script>
    (function () {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggle = document.getElementById('sidebarToggle');
        if (!sidebar || !backdrop || !toggle) return;

        const closeSidebar = () => {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        };

        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });
        backdrop.addEventListener('click', closeSidebar);
        sidebar.querySelectorAll('.nav-link').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) closeSidebar();
            });
        });
    })();
</script>
@stack('scripts')
</body>
</html>
