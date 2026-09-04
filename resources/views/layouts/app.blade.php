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
    @php
        $user = Auth::user();
        $tenantIsApproved = $user->isSuperadmin() || $user->tenant?->isApproved();
        $tenantNavItems = [
            [
                'label' => 'Dashboard',
                'href' => url('/dashboard'),
                'active' => request()->is('dashboard'),
                'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4V4Zm9 0h7v4h-7V4ZM4 13h4v7H4v-7Zm6 0h10v7H10v-7Z"/></svg>',
            ],
            [
                'label' => 'Almacen',
                'active' => request()->routeIs('products.*')
                    || request()->routeIs('restocks.*')
                    || request()->routeIs('brands.*')
                    || request()->routeIs('categories.*')
                    || request()->routeIs('presentations.*'),
                'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Zm9-2.3L6.8 7.8 12 10.4l5.2-2.6L12 5.2Zm-6 4.2v5.9l5 2.5v-5.9l-5-2.5Zm7 8.4 5-2.5V9.4l-5 2.5v5.9Z"/></svg>',
                'children' => array_values(array_filter([
                    ! $user->isStaff() ? [
                        'label' => 'Marcas',
                        'href' => route('brands.index'),
                        'active' => request()->routeIs('brands.*'),
                        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h8l6 6-8 8-6-6V4Zm4 3a1.5 1.5 0 1 0 0 3A1.5 1.5 0 0 0 9 7Z"/></svg>',
                    ] : null,
                    ! $user->isStaff() ? [
                        'label' => 'Categorías',
                        'href' => route('categories.index'),
                        'active' => request()->routeIs('categories.*'),
                        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h7v6H4V5Zm9 0h7v4h-7V5ZM4 13h7v6H4v-6Zm9-2h7v8h-7v-8Z"/></svg>',
                    ] : null,
                    ! $user->isStaff() ? [
                        'label' => 'Presentaciones',
                        'href' => route('presentations.index'),
                        'active' => request()->routeIs('presentations.*'),
                        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h10l1 4v14H6V7l1-4Zm2 2-.5 2h7L15 5H9Zm0 5v8h6v-8H9Z"/></svg>',
                    ] : null,
                    [
                        'label' => 'Productos',
                        'href' => route('products.index'),
                        'active' => request()->routeIs('products.*'),
                        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 4 6v12l8 4 8-4V6l-8-4Zm0 2.2 5.6 2.8L12 9.8 6.4 7 12 4.2ZM6 8.6l5 2.5v8.3l-5-2.5V8.6Zm7 10.8v-8.3l5-2.5v8.3l-5 2.5Z"/></svg>',
                    ],
                    ! $user->isStaff() ? [
                        'label' => 'Recompras',
                        'href' => route('restocks.index'),
                        'active' => request()->routeIs('restocks.*'),
                        'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5V2l4 4-4 4V7a5 5 0 1 0 4.9 6h2A7 7 0 1 1 12 5Z"/></svg>',
                    ] : null,
                ])),
            ],
            [
                'label' => 'Clientes',
                'href' => route('customers.index'),
                'active' => request()->routeIs('customers.*'),
                'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-4.4 0-8 2-8 4.5V21h16v-2.5C20 16 16.4 14 12 14Z"/></svg>',
            ],
            ...($user->canManageSuppliers() ? [[
                'label' => 'Proveedores',
                'href' => route('suppliers.index'),
                'active' => request()->routeIs('suppliers.*'),
                'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18v-2H3v2Zm2-4h4v-6H5v6Zm5 0h4V7h-4v10Zm5 0h4V3h-4v14Z"/></svg>',
            ]] : []),
            [
                'label' => 'Ventas',
                'href' => route('sales.index'),
                'active' => request()->routeIs('sales.*'),
                'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4h10l1 4H6l1-4Zm-1 6h12v10H6V10Zm2 2v2h8v-2H8Zm0 4v2h5v-2H8Z"/></svg>',
            ],
            ...($user->canAccessFelConfig() ? [[
                'label' => 'Config FEL',
                'href' => route('fel-configs.index'),
                'active' => request()->routeIs('fel-configs.*'),
                'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m19.4 13 .9-1.5-1.7-3-.9.2a6.8 6.8 0 0 0-1.4-.8L16 7h-4l-.3 1a6.8 6.8 0 0 0-1.4.8l-.9-.2-1.7 3 .9 1.5a7.5 7.5 0 0 0 0 1.8l-.9 1.5 1.7 3 .9-.2c.4.3.9.6 1.4.8l.3 1h4l.3-1c.5-.2 1-.5 1.4-.8l.9.2 1.7-3-.9-1.5a7.5 7.5 0 0 0 0-1.8ZM14 15.5A2.5 2.5 0 1 1 14 10.5a2.5 2.5 0 0 1 0 5Z"/></svg>',
            ]] : []),
            [
                'label' => 'Empresa',
                'href' => route('company-settings.edit'),
                'active' => request()->routeIs('company-settings.*'),
                'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h16v-2H4v2Zm2-4h3V4H6v12Zm5 0h3V8h-3v8Zm5 0h3V11h-3v5Z"/></svg>',
            ],
        ];

        if (! $tenantIsApproved && ! $user->isSuperadmin()) {
            $tenantNavItems = array_values(array_filter($tenantNavItems, fn ($item) => $item['label'] === 'Dashboard'));
        }
    @endphp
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
                @foreach($tenantNavItems as $item)
                <li class="nav-item">
                    @if(isset($item['children']))
                    <details class="nav-group" {{ $item['active'] ? 'open' : '' }}>
                        <summary class="nav-link nav-link-with-icon nav-group-toggle {{ $item['active'] ? 'active' : '' }}">
                            <span class="nav-icon">{!! $item['icon'] !!}</span>
                            <span>{{ $item['label'] }}</span>
                            <span class="nav-group-caret" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg>
                            </span>
                        </summary>
                        <div class="nav-group-menu">
                            @foreach($item['children'] as $child)
                            <a class="nav-link nav-link-with-icon nav-group-link {{ $child['active'] ? 'active' : '' }}" href="{{ $child['href'] }}">
                                <span class="nav-icon">{!! $child['icon'] !!}</span>
                                <span>{{ $child['label'] }}</span>
                            </a>
                            @endforeach
                        </div>
                    </details>
                    @else
                    <a class="nav-link nav-link-with-icon {{ $item['active'] ? 'active' : '' }}" href="{{ $item['href'] }}">
                        <span class="nav-icon">{!! $item['icon'] !!}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                    @endif
                </li>
                @endforeach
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
                    @foreach($tenantNavItems as $item)
                    <li class="nav-item">
                        @if(isset($item['children']))
                        <details class="nav-group" {{ $item['active'] ? 'open' : '' }}>
                            <summary class="nav-link nav-link-with-icon nav-group-toggle {{ $item['active'] ? 'active' : '' }}">
                                <span class="nav-icon">{!! $item['icon'] !!}</span>
                                <span>{{ $item['label'] }}</span>
                                <span class="nav-group-caret" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg>
                                </span>
                            </summary>
                            <div class="nav-group-menu">
                                @foreach($item['children'] as $child)
                                <a class="nav-link nav-link-with-icon nav-group-link {{ $child['active'] ? 'active' : '' }}" href="{{ $child['href'] }}">
                                    <span class="nav-icon">{!! $child['icon'] !!}</span>
                                    <span>{{ $child['label'] }}</span>
                                </a>
                                @endforeach
                            </div>
                        </details>
                        @else
                        <a class="nav-link nav-link-with-icon {{ $item['active'] ? 'active' : '' }}" href="{{ $item['href'] }}">
                            <span class="nav-icon">{!! $item['icon'] !!}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                        @endif
                    </li>
                    @endforeach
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
