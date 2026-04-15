<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SaaS POS Guatemala')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body { font-family: system-ui, sans-serif; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 0.5rem 1rem; display: block; }
        .sidebar a:hover { color: white; background: #34495e; }
        .sidebar .active { color: white; background: #3498db; }
    </style>
</head>
<body>
    @auth
    <div class="container-fluid">
        <div class="row">
            @if(Auth::user()->isSuperadmin())
            <nav class="col-md-2 d-md-block sidebar py-3">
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
            <nav class="col-md-2 d-md-block sidebar py-3">
                <div class="text-center mb-4">
                    <h5 class="text-white">{{ Auth::user()->tenant?->name }}</h5>
                    <small class="text-light">{{ Auth::user()->role }}</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Productos</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Clientes</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">Ventas</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('fel-configs.*') ? 'active' : '' }}" href="{{ route('fel-configs.index') }}">Config FEL</a></li>
                </ul>
                <hr class="border-light">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">Cerrar sesión</button>
                </form>
            </nav>
            @endif
            <main class="col-md-10 ms-sm-auto px-4 py-4">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if(session('info'))
                    <div class="alert alert-info">{{ session('info') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @else
    @yield('content')
    @endauth
    @stack('scripts')
</body>
</html>