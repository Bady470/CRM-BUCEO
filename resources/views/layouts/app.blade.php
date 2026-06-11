<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRM Buceo Providencia')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
    <style>
        :root {
            --ocean-deep: #0c1e3a;
            --ocean-mid: #0f2b5c;
            --ocean-light: #1a4a7a;
            --ocean-accent: #00b4d8;
            --ocean-glow: #38bdf8;
            --ocean-surface: #e0f0ff;
            --sidebar-width: 16.666%;
        }

        body {
            background-color: #e2e8f0;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        /* ── Sidebar ─────────────────────────────────────── */
        .sidebar {
            background: linear-gradient(180deg, var(--ocean-deep) 0%, var(--ocean-mid) 40%, #0a2444 100%);
            color: rgba(255,255,255,0.85);
            padding: 0;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(0,180,216,0.08);
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(0,180,216,0.2); border-radius: 99px; }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1.25rem;
            text-align: center;
            border-bottom: 1px solid rgba(0,180,216,0.10);
            flex-shrink: 0;
        }
        .sidebar-brand .brand-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, rgba(0,180,216,0.20), rgba(56,189,248,0.08));
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #7dd3fc;
            margin-bottom: 0.6rem;
        }
        .sidebar-brand h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #f1f5f9;
            margin: 0;
            letter-spacing: -0.01em;
        }
        .sidebar-brand small {
            color: rgba(148,163,184,0.7);
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .sidebar-nav {
            padding: 0.5rem 0;
            flex: 1;
        }

        .sidebar .nav-title {
            color: rgba(0,180,216,0.55);
            font-weight: 600;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            padding: 1.25rem 1.25rem 0.4rem;
        }

        .sidebar a, .sidebar .nav-link {
            color: rgba(226,232,240,0.75);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 1.25rem;
            margin: 0.1rem 0.5rem;
            border-radius: 10px;
            transition: all 0.2s ease;
            font-size: 0.88rem;
            font-weight: 500;
            position: relative;
        }
        .sidebar a i, .sidebar .nav-link i {
            width: 1.1rem;
            text-align: center;
            font-size: 0.9rem;
            color: rgba(148,163,184,0.6);
            transition: color 0.2s ease;
        }
        .sidebar a:hover, .sidebar .nav-link:hover {
            background: rgba(0,180,216,0.10);
            color: #f1f5f9;
            padding-left: 1.5rem;
        }
        .sidebar a:hover i, .sidebar .nav-link:hover i {
            color: #7dd3fc;
        }
        .sidebar a.active, .sidebar .nav-link.active {
            background: rgba(0,180,216,0.12);
            color: #f1f5f9;
        }
        .sidebar a.active i, .sidebar .nav-link.active i {
            color: #7dd3fc;
        }
        .sidebar a.active::before, .sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: var(--ocean-accent);
            border-radius: 0 3px 3px 0;
        }

        .sidebar-footer {
            padding: 0.75rem;
            border-top: 1px solid rgba(0,180,216,0.08);
            flex-shrink: 0;
        }
        .sidebar-footer form {
            margin: 0;
        }
        .sidebar-footer .btn-logout {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            padding: 0.6rem 0.75rem;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: rgba(226,232,240,0.6);
            font-size: 0.88rem;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .sidebar-footer .btn-logout:hover {
            background: rgba(239,68,68,0.12);
            color: #fca5a5;
        }
        .sidebar-footer .btn-logout i {
            width: 1.1rem;
            text-align: center;
        }

        /* ── Notifications Badge ─────────────────────────── */
        .notif-badge {
            position:absolute; top:-4px; right:-4px;
            background:#dc2626; color:#fff; font-size:0.6rem;
            font-weight:700; width:18px; height:18px;
            border-radius:50%; display:flex;
            align-items:center; justify-content:center;
        }
        .notif-dropdown { width:360px; max-height:400px; overflow-y:auto; }
        .notif-dropdown .dropdown-item { white-space:normal; padding:0.75rem 1rem; }
        .notif-dropdown .dropdown-item.unread { background:rgba(0,180,216,0.05); }
        body.dark-mode .notif-dropdown { background:#111827; border-color:rgba(148,163,184,0.16); }
        body.dark-mode .notif-dropdown .dropdown-item { color:#e2e8f0; }
        body.dark-mode .notif-dropdown .dropdown-item:hover { background:rgba(0,180,216,0.08); }
        body.dark-mode .notif-dropdown .border-bottom { border-color:rgba(148,163,184,0.10) !important; }

        /* ── Main Content ────────────────────────────────── */
        .main-content {
            padding: 28px;
            background: transparent;
            min-height: calc(100vh - 60px);
        }

        .page-body {
            background: #f0f6fc;
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
        }

        /* ── Navbar ──────────────────────────────────────── */
        .navbar-custom {
            background: linear-gradient(135deg, var(--ocean-deep) 0%, var(--ocean-mid) 100%);
            border: 1px solid rgba(0,180,216,0.08);
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-text {
            color: #f1f5f9;
        }
        .navbar-custom .navbar-brand i {
            color: #7dd3fc;
        }

        .dark-mode-toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.8);
            border-radius: 999px;
            padding: 0.45rem 0.85rem;
            font-size: 0.82rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .dark-mode-toggle:hover {
            background: rgba(255,255,255,0.12);
        }
        .dark-mode-toggle.active {
            background: rgba(255,255,255,0.90);
            color: var(--ocean-deep);
        }

        /* ── Cards ───────────────────────────────────────── */
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background: linear-gradient(135deg, var(--ocean-accent), #0ea5e9);
            color: white;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--ocean-accent), #0ea5e9);
            border: none;
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0,180,216,0.25);
        }
        .table {
            background-color: white;
        }

        /* ── Badges ──────────────────────────────────────── */
        .badge-inscrito { background-color: #2ec4b6; color: #fff; }
        .badge-caliente { background-color: #ff6b35; color: #fff; }
        .badge-tibio    { background-color: #ffd166; color: #1f2937; }
        .badge-frio     { background-color: #00b4d8; color: #fff; }
        .badge-descartado { background-color: #4d7a90; color: #fff; }

        /* ── Dark Mode ───────────────────────────────────── */
        body.dark-mode {
            background-color: #081421;
            color: #e2e8f0;
        }
        body.dark-mode .page-body {
            background: #0b1727;
            border-color: rgba(0, 180, 216, 0.08);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }
        body.dark-mode .sidebar {
            background: linear-gradient(180deg, #050d1f 0%, #0a1628 40%, #0b1a30 100%);
            border-right-color: rgba(0,180,216,0.05);
        }
        body.dark-mode .sidebar a, body.dark-mode .sidebar .nav-link {
            color: rgba(226,232,240,0.6);
        }
        body.dark-mode .sidebar a i, body.dark-mode .sidebar .nav-link i {
            color: rgba(148,163,184,0.35);
        }
        body.dark-mode .sidebar a:hover, body.dark-mode .sidebar .nav-link:hover {
            background: rgba(0,180,216,0.08);
            color: #e2e8f0;
        }
        body.dark-mode .sidebar a:hover i, body.dark-mode .sidebar .nav-link:hover i {
            color: #7dd3fc;
        }
        body.dark-mode .sidebar a.active, body.dark-mode .sidebar .nav-link.active {
            background: rgba(0,180,216,0.10);
            color: #e2e8f0;
        }
        body.dark-mode .sidebar a.active i, body.dark-mode .sidebar .nav-link.active i {
            color: #7dd3fc;
        }
        body.dark-mode .sidebar-brand h4 {
            color: #cbd5e1;
        }
        body.dark-mode .sidebar .nav-title {
            color: rgba(0,180,216,0.40);
        }
        body.dark-mode .navbar-custom {
            background: linear-gradient(135deg, #050d1f 0%, #0a1628 100%);
        }
        body.dark-mode .navbar-custom .navbar-brand,
        body.dark-mode .navbar-custom .navbar-text {
            color: #cbd5e1;
        }
        body.dark-mode .card {
            background-color: #111827;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.18);
        }
        body.dark-mode .btn-primary {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
        }
        body.dark-mode .btn-primary:hover {
            box-shadow: 0 6px 20px rgba(0,180,216,0.20);
        }
        body.dark-mode .alert {
            background-color: rgba(148, 163, 184, 0.16);
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.25);
        }
        body.dark-mode .table {
            background-color: transparent;
            color: #e2e8f0;
        }
        body.dark-mode .sidebar-footer .btn-logout {
            color: rgba(226,232,240,0.5);
        }
        body.dark-mode .sidebar-footer .btn-logout:hover {
            background: rgba(239,68,68,0.10);
            color: #fca5a5;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row align-items-start">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="sidebar-brand">
                    <div class="brand-icon">
                        <i class="fas fa-water"></i>
                    </div>
                    <h4>CRM Buceo</h4>
                    <small>Providencia</small>
                </div>

                <div class="sidebar-nav">
                    <div class="nav-title">Menú Principal</div>
                    <a href="{{ route('dashboard') }}" class="nav-link"><i class="fas fa-chart-line"></i> Dashboard</a>

                    <div class="nav-title">Gestión</div>
                    <a href="{{ route('leads.index') }}" class="nav-link"><i class="fas fa-users"></i> Leads/Clientes</a>
                    <a href="{{ route('leads.kanban') }}" class="nav-link"><i class="fas fa-columns"></i> Pipeline Kanban</a>
                    <a href="{{ route('viajes.index') }}" class="nav-link"><i class="fas fa-plane"></i> Viajes</a>
                    <a href="{{ route('viajes.calendar') }}" class="nav-link"><i class="fas fa-calendar-alt"></i> Calendario</a>
                    <a href="{{ route('pagos.index') }}" class="nav-link"><i class="fas fa-money-bill"></i> Pagos</a>
                    <a href="{{ route('documentos.index') }}" class="nav-link"><i class="fas fa-file-alt"></i> Documentos</a>

                    <div class="nav-title">Acciones</div>
                    <a href="{{ route('leads.create') }}" class="nav-link"><i class="fas fa-plus"></i> Nuevo Lead</a>
                    <a href="{{ route('viajes.create') }}" class="nav-link"><i class="fas fa-plus"></i> Nuevo Viaje</a>
                </div>

                <div class="sidebar-footer">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-dark navbar-custom rounded mb-4">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">
                            <i class="fas fa-water me-1"></i> CRM Buceo Providencia
                        </span>
                        @auth
                            <div class="d-flex align-items-center ms-auto gap-2">
                                <!-- Notifications Bell -->
                                <div class="dropdown" id="notifDropdown">
                                    <button class="dark-mode-toggle position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="min-width:42px;justify-content:center;" id="notifBell">
                                        <i class="fas fa-bell"></i>
                                        @if (Auth::user()->unreadNotifications->count() > 0)
                                            <span class="notif-badge">{{ Auth::user()->unreadNotifications->count() }}</span>
                                        @endif
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0 shadow">
                                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom" style="border-color:rgba(0,180,216,0.10);">
                                            <strong style="font-size:0.82rem;">Notificaciones</strong>
                                            <a href="{{ route('notifications.index') }}" style="font-size:0.75rem;color:var(--ocean-accent);text-decoration:none;">Ver todas</a>
                                        </div>
                                        @php $recentNotifs = Auth::user()->notifications()->orderByDesc('created_at')->take(5)->get(); @endphp
                                        @forelse ($recentNotifs as $n)
                                            @php
                                                $d = $n->data;
                                                $icon = match($d['tipo'] ?? '') { 'pago_atrasado' => 'fa-hourglass-end text-danger', 'documento_faltante' => 'fa-file-excel text-warning', 'lead_estado_cambiado' => 'fa-exchange-alt text-info', default => 'fa-circle' };
                                                $text = $d['lead_nombre'] ?? 'Notificación';
                                            @endphp
                                            <a href="{{ $d['url'] ?? '#' }}" class="dropdown-item {{ $n->read_at ? '' : 'unread' }}" style="font-size:0.82rem;">
                                                <i class="fas {{ $icon }} me-2"></i>
                                                {{ Str::limit($text, 35) }}
                                                <small class="d-block text-muted" style="font-size:0.7rem;">{{ $n->created_at->diffForHumans() }}</small>
                                            </a>
                                        @empty
                                            <div class="text-center py-3" style="font-size:0.8rem;color:#94a3b8;">
                                                <i class="fas fa-check-circle me-1"></i> Sin notificaciones
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <span class="navbar-text">
                                    Bienvenido, {{ Auth::user()->name }}
                                </span>
                                <button id="global-dark-mode-toggle" class="dark-mode-toggle" type="button" aria-label="Cambiar modo oscuro">
                                    <i class="fas fa-moon"></i>
                                    Oscuro
                                </button>
                            </div>
                        @endauth
                    </div>
                </nav>

                <div class="page-body">
                    <!-- Alerts -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>¡Error!</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Page Content -->
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const body = document.body;
            const toggle = document.getElementById('global-dark-mode-toggle');
            const storageKey = 'crmBuceoTheme';
            const currentTheme = localStorage.getItem(storageKey);

            const updateToggle = function(isDark) {
                toggle.classList.toggle('active', isDark);
                toggle.innerHTML = `<i class="fas fa-${isDark ? 'sun' : 'moon'}"></i> ${isDark ? 'Claro' : 'Oscuro'}`;
            };

            if (currentTheme === 'dark') {
                body.classList.add('dark-mode');
            }

            if (toggle) {
                const isDark = body.classList.contains('dark-mode');
                updateToggle(isDark);
                toggle.addEventListener('click', function() {
                    body.classList.toggle('dark-mode');
                    const isDarkNow = body.classList.contains('dark-mode');
                    localStorage.setItem(storageKey, isDarkNow ? 'dark' : 'light');
                    updateToggle(isDarkNow);
                });
            }

            const currentPath = window.location.pathname.replace(/\/+$/, '');
            document.querySelectorAll('.sidebar .nav-link').forEach(function(link) {
                const href = link.getAttribute('href');
                if (!href) return;
                const linkPath = href.includes('://') ? new URL(href).pathname.replace(/\/+$/, '') : href.replace(/\/+$/, '');
                if (linkPath === '/dashboard') {
                    if (currentPath === linkPath) link.classList.add('active');
                } else if (currentPath.startsWith(linkPath) && linkPath !== '/') {
                    link.classList.add('active');
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
