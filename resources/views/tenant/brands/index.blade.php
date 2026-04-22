@extends('layouts.app')
@section('title', 'Marcas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Marcas</h1>
    <a href="{{ route('brands.create') }}" class="btn btn-primary">Nueva Marca</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('brands.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-10">
                <label for="search" class="form-label">Buscar marca</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Ejemplo: Lala"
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
                <a href="{{ route('brands.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
        @endif
    </div>
</div>

<div class="d-none d-md-block">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Marca</th>
                <th>Productos vinculados</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($brands as $brand)
            <tr>
                <td>{{ $brand->name }}</td>
                <td>{{ $brand->products_count }}</td>
                <td>
                    <a href="{{ route('brands.edit', $brand) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form method="POST" action="{{ route('brands.destroy', $brand) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar marca?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">No hay marcas registradas</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @forelse($brands as $brand)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-2">{{ $brand->name }}</h5>
            <p class="mb-3"><strong>Productos vinculados:</strong> {{ $brand->products_count }}</p>
            <div class="d-grid gap-2">
                <a href="{{ route('brands.edit', $brand) }}" class="btn btn-sm btn-warning">Editar</a>
                <form method="POST" action="{{ route('brands.destroy', $brand) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('¿Eliminar marca?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay marcas registradas</div>
    </div>
    @endforelse
</div>

{{ $brands->links() }}
@endsection
