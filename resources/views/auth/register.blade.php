<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | CRM Buceo Providencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0c1e3a 0%, #0f2b5c 30%, #1a4a7a 60%, #0d5e7a 100%);
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 20% 50%, rgba(0, 180, 216, 0.10) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 20%, rgba(0, 119, 182, 0.08) 0%, transparent 50%);
            pointer-events: none;
        }
        .wave-container {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 120px;
            overflow: hidden;
            pointer-events: none;
        }
        .wave {
            position: absolute;
            bottom: 0;
            width: 200%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120'%3E%3Cpath d='M0,60 C200,120 400,0 600,60 C800,120 1000,0 1200,60 L1200,120 L0,120 Z' fill='rgba(255,255,255,0.04)'/%3E%3C/svg%3E") repeat-x;
            background-size: 1200px 120px;
            animation: waveMove 12s linear infinite;
        }
        .wave:nth-child(2) {
            bottom: -10px;
            opacity: 0.5;
            animation: waveMove 8s linear infinite reverse;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120'%3E%3Cpath d='M0,60 C200,120 400,0 600,60 C800,120 1000,0 1200,60 L1200,120 L0,120 Z' fill='rgba(0,180,216,0.06)'/%3E%3C/svg%3E");
        }
        @keyframes waveMove {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .auth-wrapper {
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.7s ease-out;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .brand {
            text-align: center;
            margin-bottom: 2rem;
        }
        .brand-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, rgba(0,180,216,0.20), rgba(0,119,182,0.10));
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: #7dd3fc;
            animation: float 4s ease-in-out infinite;
            backdrop-filter: blur(8px);
        }
        .brand h1 {
            color: #f8fafc;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin: 0;
        }
        .brand p {
            color: rgba(148,163,184,0.85);
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }
        .auth-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 24px;
            padding: 2.25rem 2rem;
            box-shadow: 0 30px 60px rgba(0,0,0,0.30), inset 0 1px 0 rgba(255,255,255,0.08);
        }
        .auth-card .form-label {
            color: rgba(226,232,240,0.80);
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.4rem;
        }
        .auth-card .form-control {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 14px;
            padding: 0.8rem 1rem;
            color: #f1f5f9;
            font-size: 0.95rem;
            transition: all 0.25s ease;
        }
        .auth-card .form-control::placeholder {
            color: rgba(148,163,184,0.40);
        }
        .auth-card .form-control:focus {
            background: rgba(255,255,255,0.10);
            border-color: rgba(56,189,248,0.50);
            box-shadow: 0 0 0 4px rgba(56,189,248,0.10), 0 4px 12px rgba(0,0,0,0.15);
            color: #f8fafc;
            outline: none;
        }
        .auth-card .form-control:-webkit-autofill,
        .auth-card .form-control:-webkit-autofill:hover,
        .auth-card .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: #f1f5f9;
            -webkit-box-shadow: 0 0 0px 1000px rgba(15,23,42,0.95) inset;
            transition: background-color 5000s ease-in-out 0s;
        }
        .auth-card .input-group-icon {
            position: relative;
        }
        .auth-card .input-group-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(148,163,184,0.40);
            font-size: 0.95rem;
            transition: color 0.25s ease;
            pointer-events: none;
        }
        .auth-card .input-group-icon .form-control {
            padding-left: 2.6rem;
        }
        .auth-card .input-group-icon:focus-within i {
            color: rgba(56,189,248,0.70);
        }
        .btn-auth {
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            border: none;
            border-radius: 14px;
            padding: 0.85rem;
            font-weight: 700;
            font-size: 1rem;
            color: #0c1e3a;
            width: 100%;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(56,189,248,0.30);
        }
        .btn-auth:active {
            transform: translateY(0);
        }
        .btn-auth::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.15) 50%, transparent 60%);
            background-size: 200% 100%;
            transition: background-position 0.6s ease;
        }
        .btn-auth:hover::after {
            background-position: -200% 0;
        }
        .auth-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .auth-link a {
            color: rgba(148,163,184,0.80);
            text-decoration: none;
            font-size: 0.88rem;
            transition: color 0.25s ease;
        }
        .auth-link a:hover {
            color: #7dd3fc;
        }
        .auth-link a i {
            margin-right: 0.35rem;
            font-size: 0.75rem;
        }
        .alert-custom {
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.20);
            border-radius: 14px;
            color: #fca5a5;
            padding: 0.85rem 1rem;
            font-size: 0.85rem;
            margin-bottom: 1.25rem;
        }
        .alert-custom ul { padding-left: 1.25rem; margin: 0; }
        .auth-card .mb-3 {
            margin-bottom: 1.25rem !important;
        }
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(148,163,184,0.40);
            cursor: pointer;
            padding: 0.25rem;
            font-size: 0.9rem;
            transition: color 0.25s ease;
        }
        .password-toggle:hover {
            color: rgba(148,163,184,0.75);
        }
        .bubbles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        .bubble {
            position: absolute;
            bottom: -60px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
            animation: bubbleRise linear infinite;
        }
        @keyframes bubbleRise {
            0% { transform: translateY(0) scale(1); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 0.6; }
            100% { transform: translateY(-110vh) scale(0.3); opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="bubbles" id="bubbles"></div>
    <div class="wave-container">
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

    <div class="auth-wrapper">
        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-water"></i>
            </div>
            <h1>CRM Buceo Providencia</h1>
            <p>Creación de cuenta nueva</p>
        </div>

        <div class="auth-card">
            @if ($errors->any())
                <div class="alert-custom">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3 input-group-icon">
                    <label for="name" class="form-label">Nombre completo</label>
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Tu nombre" required autofocus>
                </div>
                <div class="mb-3 input-group-icon">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="tucorreo@ejemplo.com" required>
                </div>
                <div class="mb-3 input-group-icon">
                    <label for="password" class="form-label">Contraseña</label>
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Mínimo 8 caracteres" required>
                    <button type="button" class="password-toggle" id="togglePassword" tabindex="-1" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="mb-3 input-group-icon">
                    <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Repite la contraseña" required>
                    <button type="button" class="password-toggle" id="toggleConfirm" tabindex="-1" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <button type="submit" class="btn-auth">
                    <i class="fas fa-user-plus me-2"></i> Registrarme
                </button>
            </form>

            <div class="auth-link">
                <a href="{{ route('login') }}">
                    <i class="fas fa-arrow-right-to-bracket"></i> Ya tengo una cuenta
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const toggle = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            if (toggle && password) {
                toggle.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    this.querySelector('i').className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
                });
            }
            const toggle2 = document.getElementById('toggleConfirm');
            const confirmField = document.getElementById('password_confirmation');
            if (toggle2 && confirmField) {
                toggle2.addEventListener('click', function() {
                    const type = confirmField.getAttribute('type') === 'password' ? 'text' : 'password';
                    confirmField.setAttribute('type', type);
                    this.querySelector('i').className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
                });
            }

            const bubblesContainer = document.getElementById('bubbles');
            if (bubblesContainer) {
                for (let i = 0; i < 20; i++) {
                    const bubble = document.createElement('div');
                    bubble.className = 'bubble';
                    const size = Math.random() * 40 + 10;
                    bubble.style.width = size + 'px';
                    bubble.style.height = size + 'px';
                    bubble.style.left = Math.random() * 100 + '%';
                    bubble.style.animationDuration = (Math.random() * 15 + 10) + 's';
                    bubble.style.animationDelay = (Math.random() * 15) + 's';
                    bubblesContainer.appendChild(bubble);
                }
            }
        })();
    </script>
</body>
</html>
