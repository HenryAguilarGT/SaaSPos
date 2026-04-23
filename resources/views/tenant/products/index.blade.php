@extends('layouts.app')
@section('title', 'Productos')
@section('content')
@php($user = Auth::user())
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Productos</h1>
    @if($user->canManageProducts())
        <div class="d-flex gap-2">
            <a href="{{ route('restocks.create') }}" class="btn btn-outline-primary">Reabastecer</a>
            <a href="{{ route('products.create') }}" class="btn btn-primary">Nuevo Producto</a>
        </div>
    @endif
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('products.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-6">
                <label for="search" class="form-label">Buscar producto</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Nombre, SKU, código de barras, proveedor o catálogo"
                >
            </div>
            <div class="col-12 col-md-4">
                <label for="expiration_date" class="form-label">Fecha de vencimiento</label>
                <input
                    type="date"
                    name="expiration_date"
                    id="expiration_date"
                    class="form-control"
                    value="{{ $expirationDate }}"
                >
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </form>

        @if($search || $expirationDate)
            <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small">Filtros activos:</span>
                @if($search)
                    <span class="badge bg-light text-dark border">Búsqueda: {{ $search }}</span>
                @endif
                @if($expirationDate)
                    <span class="badge bg-light text-dark border">Vence: {{ \Illuminate\Support\Carbon::parse($expirationDate)->format('d/m/Y') }}</span>
                @endif
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
        @endif
    </div>
</div>

<div class="d-none d-md-block">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>SKU</th>
                <th>Marca</th>
                <th>Categoría</th>
                <th>Presentación</th>
                <th>Proveedor</th>
                <th>Código de barras</th>
                <th>Precio</th>
                <th>Perecedero</th>
                <th>Vence</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td><code>{{ $product->sku }}</code></td>
                <td>{{ $product->brand?->name ?? 'N/A' }}</td>
                <td>{{ $product->category?->name ?? 'N/A' }}</td>
                <td>{{ $product->presentation?->name ?? 'N/A' }}</td>
                <td>{{ $product->supplier?->name ?? 'N/A' }}</td>
                <td><code>{{ $product->barcode }}</code></td>
                <td>Q {{ number_format($product->price, 2) }}</td>
                <td>{{ $product->is_perishable ? 'Sí' : 'No' }}</td>
                <td>{{ $product->expiration_date?->format('d/m/Y') ?? 'N/A' }}</td>
                <td>
                    @if($product->is_active)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">Ver</a>
                    @if($user->canManageProducts())
                        <a href="{{ route('restocks.create', ['product_id' => $product->id]) }}" class="btn btn-sm btn-primary">Recompra</a>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="12" class="text-center">No hay productos</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @forelse($products as $product)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h5 class="card-title mb-1">{{ $product->name }}</h5>
                    <small class="text-muted">SKU: {{ $product->sku ?: 'N/A' }}</small>
                </div>
                @if($product->is_active)
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-secondary">Inactivo</span>
                @endif
            </div>
            <p class="mb-1"><strong>Marca:</strong> {{ $product->brand?->name ?? 'N/A' }}</p>
            <p class="mb-1"><strong>Categoría:</strong> {{ $product->category?->name ?? 'N/A' }}</p>
            <p class="mb-1"><strong>Presentación:</strong> {{ $product->presentation?->name ?? 'N/A' }}</p>
            <p class="mb-1"><strong>Proveedor:</strong> {{ $product->supplier?->name ?? 'N/A' }}</p>
            <p class="mb-1"><strong>Código:</strong> {{ $product->barcode ?: 'N/A' }}</p>
            <p class="mb-1"><strong>Precio:</strong> Q {{ number_format($product->price, 2) }}</p>
            <p class="mb-1"><strong>Perecedero:</strong> {{ $product->is_perishable ? 'Sí' : 'No' }}</p>
            <p class="mb-3"><strong>Vence:</strong> {{ $product->expiration_date?->format('d/m/Y') ?? 'N/A' }}</p>
            <div class="d-grid gap-2">
                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">Ver</a>
                @if($user->canManageProducts())
                    <a href="{{ route('restocks.create', ['product_id' => $product->id]) }}" class="btn btn-sm btn-primary">Recompra</a>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay productos</div>
    </div>
    @endforelse
</div>

{{ $products->links() }}
@endsection
