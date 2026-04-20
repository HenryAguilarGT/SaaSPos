@extends('layouts.app')
@section('title', 'Proveedores')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Proveedores</h1>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">Nuevo Proveedor</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('suppliers.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-10">
                <label for="search" class="form-label">Buscar proveedor</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Nombre, contacto, teléfono, NIT o dirección"
                >
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
        </form>

        @if($search)
            <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small">Búsqueda activa:</span>
                <span class="badge bg-light text-dark border">{{ $search }}</span>
                <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
        @endif
    </div>
</div>

<div class="d-none d-md-block">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Proveedor</th>
                <th>Contacto</th>
                <th>Teléfono</th>
                <th>NIT</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr>
                <td>{{ $supplier->name }}</td>
                <td>{{ $supplier->contact_name ?: 'N/A' }}</td>
                <td>{{ $supplier->phone ?: 'N/A' }}</td>
                <td><code>{{ $supplier->nit ?: 'N/A' }}</code></td>
                <td>{{ $supplier->address ?: 'N/A' }}</td>
                <td>
                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar proveedor?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No hay proveedores registrados</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @forelse($suppliers as $supplier)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-3">{{ $supplier->name }}</h5>
            <p class="mb-1"><strong>Contacto:</strong> {{ $supplier->contact_name ?: 'N/A' }}</p>
            <p class="mb-1"><strong>Teléfono:</strong> {{ $supplier->phone ?: 'N/A' }}</p>
            <p class="mb-1"><strong>NIT:</strong> {{ $supplier->nit ?: 'N/A' }}</p>
            <p class="mb-3"><strong>Dirección:</strong> {{ $supplier->address ?: 'N/A' }}</p>
            <div class="d-grid gap-2">
                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">Editar</a>
                <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('¿Eliminar proveedor?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay proveedores registrados</div>
    </div>
    @endforelse
</div>

{{ $suppliers->links() }}
@endsection
