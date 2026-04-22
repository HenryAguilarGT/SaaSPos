@extends('layouts.app')
@section('title', 'Categorías')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Categorías</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Nueva Categoría</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('categories.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-10">
                <label for="search" class="form-label">Buscar categoría</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Ejemplo: Lácteos"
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
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
        @endif
    </div>
</div>

<div class="d-none d-md-block">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Categoría</th>
                <th>Productos vinculados</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products_count }}</td>
                <td>
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar categoría?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">No hay categorías registradas</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @forelse($categories as $category)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-2">{{ $category->name }}</h5>
            <p class="mb-3"><strong>Productos vinculados:</strong> {{ $category->products_count }}</p>
            <div class="d-grid gap-2">
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Editar</a>
                <form method="POST" action="{{ route('categories.destroy', $category) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('¿Eliminar categoría?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay categorías registradas</div>
    </div>
    @endforelse
</div>

{{ $categories->links() }}
@endsection
