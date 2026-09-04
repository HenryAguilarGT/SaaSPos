@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
    $user = Auth::user();
    $tenantIsApproved = $user->isSuperadmin() || $user->tenant?->isApproved();
    $stats = [
        [
            'title' => 'Productos',
            'value' => $user->tenant?->products->count() ?? 0,
            'meta' => 'Catálogo activo',
            'route' => route('products.index'),
            'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 4 6v12l8 4 8-4V6l-8-4Zm0 2.2 5.6 2.8L12 9.8 6.4 7 12 4.2ZM6 8.6l5 2.5v8.3l-5-2.5V8.6Zm7 10.8v-8.3l5-2.5v8.3l-5 2.5Z"/></svg>',
            'accent' => 'dashboard-card-products',
        ],
        [
            'title' => 'Clientes',
            'value' => $user->tenant?->customers->count() ?? 0,
            'meta' => 'Clientes registrados',
            'route' => route('customers.index'),
            'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-4.4 0-8 2-8 4.5V21h16v-2.5C20 16 16.4 14 12 14Z"/></svg>',
            'accent' => 'dashboard-card-customers',
        ],
        [
            'title' => 'Ventas',
            'value' => $user->tenant?->sales->count() ?? 0,
            'meta' => 'Ventas registradas',
            'route' => route('sales.index'),
            'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4h10l1 4H6l1-4Zm-1 6h12v10H6V10Zm2 2v2h8v-2H8Zm0 4v2h5v-2H8Z"/></svg>',
            'accent' => 'dashboard-card-sales',
        ],
    ];

    if ($user->canAccessFelConfig()) {
        $stats[] = [
            'title' => 'Config FEL',
            'value' => $user->tenant?->felConfig->count() ?? 0,
            'meta' => 'Configuraciones disponibles',
            'route' => route('fel-configs.index'),
            'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m19.4 13 .9-1.5-1.7-3-.9.2a6.8 6.8 0 0 0-1.4-.8L16 7h-4l-.3 1a6.8 6.8 0 0 0-1.4.8l-.9-.2-1.7 3 .9 1.5a7.5 7.5 0 0 0 0 1.8l-.9 1.5 1.7 3 .9-.2c.4.3.9.6 1.4.8l.3 1h4l.3-1c.5-.2 1-.5 1.4-.8l.9.2 1.7-3-.9-1.5a7.5 7.5 0 0 0 0-1.8ZM14 15.5A2.5 2.5 0 1 1 14 10.5a2.5 2.5 0 0 1 0 5Z"/></svg>',
            'accent' => 'dashboard-card-fel',
        ];
    }
@endphp
<h1>Dashboard</h1>
<p>Bienvenido, {{ $user->name }}</p>

@if(! $tenantIsApproved)
    <div class="alert alert-warning">
        Tu tenant está pendiente de activación. Ya puedes iniciar sesión, pero los módulos permanecerán bloqueados hasta que un administrador apruebe tu acceso.
    </div>
@else

<div class="row mt-4 g-4 dashboard-grid">
    @foreach($stats as $stat)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card dashboard-stat-card {{ $stat['accent'] }}">
                <div class="card-body">
                    <div class="dashboard-stat-top">
                        <div class="dashboard-stat-icon">{!! $stat['icon'] !!}</div>
                        <span class="dashboard-stat-meta">{{ $stat['meta'] }}</span>
                    </div>
                    <h5 class="card-title">{{ $stat['title'] }}</h5>
                    <p class="dashboard-stat-value">{{ $stat['value'] }}</p>
                    <a href="{{ $stat['route'] }}" class="btn btn-sm btn-primary dashboard-stat-action">Ver</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4">
    <a href="{{ route('sales.create') }}" class="btn btn-success btn-lg">Nueva Venta</a>
</div>
@endif
@endsection
