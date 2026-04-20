@extends('layouts.app')
@section('title', 'Tenants')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Tenants</h1>
    <a href="{{ route('owner.tenants.create') }}" class="btn btn-primary">Nuevo Tenant</a>
</div>

<div class="d-none d-md-block">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Slug</th>
                <th>NIT</th>
                <th>Estado</th>
                <th>Usuarios</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tenants as $tenant)
            <tr>
                <td>{{ $tenant->name }}</td>
                <td><code>{{ $tenant->slug }}</code></td>
                <td>{{ $tenant->nit }}</td>
                <td>
                    @switch($tenant->status)
                        @case('pending')
                            <span class="badge bg-warning">Pendiente</span>
                            @break
                        @case('approved')
                            <span class="badge bg-success">Aprobado</span>
                            @break
                        @case('suspended')
                            <span class="badge bg-danger">Suspendido</span>
                            @break
                    @endswitch
                </td>
                <td>{{ $tenant->users->count() }}</td>
                <td>
                    <a href="{{ route('owner.tenants.show', $tenant) }}" class="btn btn-sm btn-info">Ver</a>
                    @if($tenant->status === 'pending')
                        <form method="POST" action="{{ route('owner.tenants.approve', $tenant) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Aprobar</button>
                        </form>
                    @endif
                    @if($tenant->status === 'approved')
                        <form method="POST" action="{{ route('owner.tenants.suspend', $tenant) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning">Suspender</button>
                        </form>
                    @endif
                    @if($tenant->status === 'suspended')
                        <form method="POST" action="{{ route('owner.tenants.activate', $tenant) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary">Activar</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @foreach($tenants as $tenant)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h5 class="card-title mb-1">{{ $tenant->name }}</h5>
                    <small class="text-muted">{{ $tenant->slug }}</small>
                </div>
                <div>
                    @switch($tenant->status)
                        @case('pending')
                            <span class="badge bg-warning">Pendiente</span>
                            @break
                        @case('approved')
                            <span class="badge bg-success">Aprobado</span>
                            @break
                        @case('suspended')
                            <span class="badge bg-danger">Suspendido</span>
                            @break
                    @endswitch
                </div>
            </div>

            <p class="mb-1"><strong>NIT:</strong> {{ $tenant->nit ?: 'N/A' }}</p>
            <p class="mb-3"><strong>Usuarios:</strong> {{ $tenant->users->count() }}</p>

            <div class="d-grid gap-2">
                <a href="{{ route('owner.tenants.show', $tenant) }}" class="btn btn-sm btn-info">Ver</a>
                @if($tenant->status === 'pending')
                    <form method="POST" action="{{ route('owner.tenants.approve', $tenant) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success w-100">Aprobar</button>
                    </form>
                @endif
                @if($tenant->status === 'approved')
                    <form method="POST" action="{{ route('owner.tenants.suspend', $tenant) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-warning w-100">Suspender</button>
                    </form>
                @endif
                @if($tenant->status === 'suspended')
                    <form method="POST" action="{{ route('owner.tenants.activate', $tenant) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary w-100">Activar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

{{ $tenants->links() }}
@endsection
