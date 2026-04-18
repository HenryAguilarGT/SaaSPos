@extends('layouts.app')
@section('title', 'Productos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Productos</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('restocks.create') }}" class="btn btn-outline-primary">Reabastecer</a>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Nuevo Producto</a>
    </div>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>SKU</th>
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
                <a href="{{ route('restocks.create', ['product_id' => $product->id]) }}" class="btn btn-sm btn-primary">Recompra</a>
                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Editar</a>
                <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="9" class="text-center">No hay productos</td></tr>
        @endforelse
    </tbody>
</table>

{{ $products->links() }}
@endsection
