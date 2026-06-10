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
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
        }
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: all 0.3s;
        }
        .sidebar a:hover {
            background-color: #34495e;
            color: #3498db;
            padding-left: 30px;
        }
        .sidebar .nav-title {
            color: #3498db;
            font-weight: bold;
            padding: 20px 20px 10px;
            margin-top: 20px;
            border-top: 1px solid #34495e;
        }
        body {
            background-color: #e2e8f0;
        }
        .main-content {
            padding: 28px;
            background: transparent;
            min-height: calc(100vh - 60px);
        }
        .page-body {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            padding: 1.75rem;
        }
        body.dark-mode .page-body {
            background: #0f172a;
            border-color: rgba(148, 163, 184, 0.18);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }
        .navbar-custom {
            background-color: #15203b;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .navbar-text {
            color: #ffffff;
        }
        .dark-mode-toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(255,255,255,0.08);
            color: #ffffff;
            border-radius: 999px;
            padding: 0.45rem 0.85rem;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        .dark-mode-toggle:hover {
            background: rgba(255,255,255,0.15);
        }
        .dark-mode-toggle.active {
            background: #ffffff;
            color: #15203b;
        }
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        body.dark-mode {
            background-color: #081421;
            color: #e2e8f0;
        }
        body.dark-mode .sidebar {
            background-color: #111827;
            color: #cbd5e1;
        }
        body.dark-mode .sidebar a {
            color: #e2e8f0;
        }
        body.dark-mode .sidebar a:hover {
            background-color: #1f2937;
            color: #7dd3fc;
        }
        body.dark-mode .navbar-custom {
            background-color: #0f172a;
        }
        body.dark-mode .navbar-custom .navbar-brand,
        body.dark-mode .navbar-custom .navbar-text {
            color: #f8fafc;
        }
        body.dark-mode .card {
            background-color: #111827;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.18);
        }
        body.dark-mode .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }
        body.dark-mode .btn-primary:hover {
            background-color: #1d4ed8;
        }
        body.dark-mode .alert {
            background-color: rgba(148, 163, 184, 0.16);
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.25);
        }
        .card-header {
            background-color: #3498db;
            color: white;
            border: none;
        }
        .btn-primary {
            background-color: #3498db;
            border: none;
        }
        .btn-primary:hover {
            background-color: #2980b9;
        }
        .table {
            background-color: white;
        }
        .badge-inscrito {
            background-color: #27ae60;
        }
        .badge-caliente {
            background-color: #e74c3c;
        }
        .badge-tibio {
            background-color: #f39c12;
        }
        .badge-frio {
            background-color: #95a5a6;
        }
        .badge-descartado {
            background-color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row align-items-start">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="text-center mb-4">
                    <h4><i class="fas fa-water"></i> CRM Buceo</h4>
                    <small>Providencia</small>
                </div>
                
                <div class="nav-title">Menú Principal</div>
                <a href="{{ route('dashboard') }}"><i class="fas fa-chart-line"></i> Dashboard</a>
                
                <div class="nav-title">Gestión</div>
                <a href="{{ route('leads.index') }}"><i class="fas fa-users"></i> Leads/Clientes</a>
                <a href="{{ route('viajes.index') }}"><i class="fas fa-plane"></i> Viajes</a>
                <a href="{{ route('pagos.index') }}"><i class="fas fa-money-bill"></i> Pagos</a>
                <a href="{{ route('documentos.index') }}"><i class="fas fa-file-alt"></i> Documentos</a>
                
                <div class="nav-title">Acciones</div>
                <a href="{{ route('leads.create') }}"><i class="fas fa-plus"></i> Nuevo Lead</a>
                <a href="{{ route('viajes.create') }}"><i class="fas fa-plus"></i> Nuevo Viaje</a>
                
                <div class="nav-title">Cuenta</div>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link" style="color: #ecf0f1; text-decoration: none; width: 100%; text-align: left; padding: 12px 20px;">
                            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                        </button>
                    </form>
                @endauth
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-dark navbar-custom rounded mb-4">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">
                            <i class="fas fa-water"></i> CRM Buceo Providencia
                        </span>
                        @auth
                            <div class="d-flex align-items-center ms-auto gap-2">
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
        })();
    </script>
    @stack('scripts')
</body>
</html>
