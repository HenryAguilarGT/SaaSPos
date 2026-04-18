<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SaaS POS Guatemala')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    @auth
    <div class="mobile-topbar d-md-none px-3 py-3 d-flex align-items-center justify-content-between">
        <button class="btn btn-icon" type="button" onclick="toggleMobileMenu()" aria-label="Abrir menú">
            <span class="hamburger"></span>
        </button>
        <div>
            <h5 class="mb-0">SaaS POS</h5>
            <small class="text-muted">Menú</small>
        </div>
    </div>
    <div id="mobileSidebarBackdrop" class="mobile-sidebar-backdrop" onclick="toggleMobileMenu(false)"></div>
    <div class="mobile-sidebar d-md-none" id="mobileSidebar">
        <div class="mobile-sidebar-header d-flex align-items-center justify-content-between px-3 py-3">
            <div>
                <h5 class="mb-0">SaaS POS</h5>
                <small class="text-muted">{{ Auth::user()->isSuperadmin() ? 'Superadmin' : Auth::user()->role }}</small>
            </div>
            <button class="btn btn-icon btn-close" type="button" onclick="toggleMobileMenu(false)" aria-label="Cerrar menú">
                &times;
            </button>
        </div>
        <div class="mobile-sidebar-body px-3 pb-3">
            <ul class="nav flex-column">
                @if(Auth::user()->isSuperadmin())
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.tenants.*') ? 'active' : '' }}" href="{{ route('owner.tenants.index') }}">Tenants</a></li>
                @else
                <li class="nav-item"><a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Productos</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('restocks.*') ? 'active' : '' }}" href="{{ route('restocks.index') }}">Recompras</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Clientes</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">Proveedores</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">Ventas</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('fel-configs.*') ? 'active' : '' }}" href="{{ route('fel-configs.index') }}">Config FEL</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('company-settings.*') ? 'active' : '' }}" href="{{ route('company-settings.edit') }}">Empresa</a></li>
                @endif
            </ul>
            <hr class="border-light">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">Cerrar sesión</button>
            </form>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            @if(Auth::user()->isSuperadmin())
            <nav class="col-md-2 d-none d-md-block sidebar py-3">
                <div class="text-center mb-4">
                    <h5 class="text-white">SaaS POS</h5>
                    <small class="text-light">Superadmin</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('owner.tenants.*') ? 'active' : '' }}" href="{{ route('owner.tenants.index') }}">Tenants</a></li>
                </ul>
                <hr class="border-light">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">Cerrar sesión</button>
                </form>
            </nav>
            @else
            <nav class="col-md-2 d-none d-md-block sidebar py-3">
                <div class="text-center mb-4">
                    <h5 class="text-white">{{ Auth::user()->tenant?->name }}</h5>
                    <small class="text-light">{{ Auth::user()->role }}</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Productos</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('restocks.*') ? 'active' : '' }}" href="{{ route('restocks.index') }}">Recompras</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Clientes</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">Proveedores</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">Ventas</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('fel-configs.*') ? 'active' : '' }}" href="{{ route('fel-configs.index') }}">Config FEL</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company-settings.*') ? 'active' : '' }}" href="{{ route('company-settings.edit') }}">Empresa</a></li>
                </ul>
                <hr class="border-light">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">Cerrar sesión</button>
                </form>
            </nav>
            @endif
            <main class="col-md-10 ms-sm-auto px-4 py-4 main-content">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if(session('info'))
                    <div class="alert alert-info">{{ session('info') }}</div>
                @endif
                @if(session('support_return_admin_id'))
                    <div class="mb-4">
                        <a href="{{ route('owner.support.return') }}" class="btn btn-secondary">Regresar a administración</a>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @else
    @yield('content')
    @endauth
    <script>
        function toggleMobileMenu(open = null) {
            const sidebar = document.getElementById('mobileSidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            const isOpen = sidebar.classList.contains('open');
            const shouldOpen = open === null ? !isOpen : open;

            if (shouldOpen) {
                sidebar.classList.add('open');
                backdrop.classList.add('open');
                document.body.classList.add('no-scroll');
            } else {
                sidebar.classList.remove('open');
                backdrop.classList.remove('open');
                document.body.classList.remove('no-scroll');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
