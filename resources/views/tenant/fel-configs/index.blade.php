@extends('layouts.app')
@section('title', 'Configuración FEL')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Configuración FEL</h1>
    <a href="{{ route('fel-configs.create') }}" class="btn btn-primary">Nueva Configuración</a>
</div>

<div class="d-none d-md-block">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Proveedor</th>
                <th>Cliente</th>
                <th>Usuario</th>
                <th>Ambiente</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($configs as $config)
            <tr>
                <td>{{ $config->provider }}</td>
                <td>{{ $config->cliente }}</td>
                <td>{{ $config->usuario }}</td>
                <td>
                    @if($config->environment === 'production')
                        <span class="badge bg-danger">Producción</span>
                    @else
                        <span class="badge bg-warning">Pruebas</span>
                    @endif
                </td>
                <td>
                    @if($config->is_active)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('fel-configs.edit', $config) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form method="POST" action="{{ route('fel-configs.destroy', $config) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No hay configuraciones</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @forelse($configs as $config)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-3">{{ $config->provider }}</h5>
            <p class="mb-1"><strong>Cliente:</strong> {{ $config->cliente }}</p>
            <p class="mb-1"><strong>Usuario:</strong> {{ $config->usuario }}</p>
            <p class="mb-1"><strong>Ambiente:</strong>
                @if($config->environment === 'production')
                    <span class="badge bg-danger">Producción</span>
                @else
                    <span class="badge bg-warning">Pruebas</span>
                @endif
            </p>
            <p class="mb-3"><strong>Estado:</strong>
                @if($config->is_active)
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-secondary">Inactivo</span>
                @endif
            </p>
            <div class="d-grid gap-2">
                <a href="{{ route('fel-configs.edit', $config) }}" class="btn btn-sm btn-warning">Editar</a>
                <form method="POST" action="{{ route('fel-configs.destroy', $config) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay configuraciones</div>
    </div>
    @endforelse
</div>
@endsection
