<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SaaS POS Guatemala')</title>
    <meta name="description" content="@yield('meta_description', 'SaaS POS Guatemala para ventas, inventario, proveedores, FEL y operación comercial moderna.')">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="marketing-body">
    <div class="marketing-shell">
        <header class="marketing-header">
            <div class="container marketing-nav">
                <a href="{{ url('/') }}" class="marketing-brand">
                    <span class="marketing-brand-mark">POS</span>
                    <span>
                        <strong>SaaS POS Guatemala</strong>
                        <small>Ventas con imagen corporativa</small>
                    </span>
                </a>

                <nav class="marketing-links d-none d-lg-flex">
                    <a href="{{ url('/') }}">Inicio</a>
                    <a href="{{ route('marketing.about') }}">Acerca de</a>
                    <a href="{{ route('marketing.pricing') }}">Precios</a>
                    <a href="{{ route('marketing.contact') }}">Contáctenos</a>
                </nav>

                <div class="marketing-actions d-none d-lg-flex">
                    <a href="{{ route('login') }}" class="btn btn-secondary">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Solicitar demo</a>
                    @endif
                </div>

                <button class="marketing-menu-toggle d-lg-none" type="button" onclick="toggleMarketingMenu()" aria-label="Abrir menú">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            <div id="marketingMobileMenu" class="marketing-mobile-menu d-lg-none">
                <div class="container">
                    <nav class="marketing-mobile-links">
                        <a href="{{ url('/') }}">Inicio</a>
                        <a href="{{ route('marketing.about') }}">Acerca de</a>
                        <a href="{{ route('marketing.pricing') }}">Precios</a>
                        <a href="{{ route('marketing.contact') }}">Contáctenos</a>
                    </nav>
                    <div class="marketing-mobile-actions">
                        <a href="{{ route('login') }}" class="btn btn-secondary w-100">Iniciar sesión</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary w-100">Solicitar demo</a>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="marketing-footer">
            <div class="container marketing-footer-grid">
                <div>
                    <h5>SaaS POS Guatemala</h5>
                    <p>Una plataforma para vender más ordenado, cobrar con confianza y presentar una imagen más sólida ante clientes y equipo.</p>
                </div>
                <div>
                    <h6>Navegación</h6>
                    <a href="{{ url('/') }}">Inicio</a>
                    <a href="{{ route('marketing.about') }}">Acerca de</a>
                    <a href="{{ route('marketing.pricing') }}">Precios</a>
                    <a href="{{ route('marketing.contact') }}">Contáctenos</a>
                </div>
                <div>
                    <h6>Acceso</h6>
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Crear cuenta</a>
                    @endif
                    <a href="{{ route('password.request') }}">Recuperar acceso</a>
                </div>
            </div>
        </footer>
    </div>
    <script>
        function toggleMarketingMenu() {
            const menu = document.getElementById('marketingMobileMenu');
            menu.classList.toggle('open');
        }
    </script>
    @stack('scripts')
</body>
</html>
