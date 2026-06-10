<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="welcome-page">
        <div class="welcome-shell">
            <header class="welcome-header">
                @if (Route::has('login'))
                    <nav class="welcome-nav">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="welcome-button button-primary">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="welcome-button button-secondary">Log in</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="welcome-button button-primary">Register</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <div class="welcome-grid">
                <section class="card-panel welcome-panel">
                    <div>
                        <h1>Bienvenido a {{ config('app.name', 'Laravel') }}</h1>
                        <p>Esta aplicación ya no utiliza Tailwind. Ahora está construida con CSS simple y JavaScript estándar.</p>
                        <div class="link-row" style="margin-top: 1.25rem;">
                            <a href="https://laravel.com/docs" target="_blank" class="link-chip">Documentación</a>
                            <a href="https://laracasts.com" target="_blank" class="link-chip">Laracasts</a>
                            <a href="https://cloud.laravel.com" target="_blank" class="link-chip">Deploy</a>
                        </div>
                    </div>

                    <div>
                        <p class="card-note">Revisa la guía del proyecto para continuar con el desarrollo y personaliza los estilos en <code>resources/css/app.css</code>.</p>
                    </div>
                </section>

                <aside class="art-card">
                    <div class="art-inner">
                        <svg viewBox="0 0 330 360" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="10" y="10" width="310" height="340" rx="32" fill="#fdfdfc" stroke="#e3e3e0" stroke-width="2" />
                            <circle cx="100" cy="120" r="20" fill="#f53003" opacity="0.9" />
                            <rect x="70" y="180" width="190" height="18" rx="8" fill="#1b1b18" opacity="0.08" />
                            <rect x="70" y="215" width="140" height="18" rx="8" fill="#1b1b18" opacity="0.08" />
                            <rect x="70" y="250" width="100" height="18" rx="8" fill="#1b1b18" opacity="0.08" />
                        </svg>
                    </div>
                </aside>
            </div>

            <section class="card-panel feature-list" style="margin-top: 1.5rem;">
                <div class="feature-item">
                    <strong>CSS limpio</strong>
                    <p>Todos los estilos principales se aplican desde <code>resources/css/app.css</code>.</p>
                </div>
                <div class="feature-item">
                    <strong>JavaScript listo</strong>
                    <p>El archivo de entrada para JavaScript está en <code>resources/js/app.js</code>.</p>
                </div>
                <div class="feature-item">
                    <strong>Sin Tailwind</strong>
                    <p>La plantilla ya no depende de Tailwind CSS ni de clases utilitarias.</p>
                </div>
            </section>
        </div>
    </body>
</html>
