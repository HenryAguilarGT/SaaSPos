@extends('layouts.app')
@section('title', 'Detalle del Producto')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Detalle del Producto</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('restocks.create', ['product_id' => $product->id]) }}" class="btn btn-primary">Registrar Recompra</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Volver a Productos</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h2 class="card-title">{{ $product->name }}</h2>
        <p class="card-text"><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</p>
        <p class="card-text"><strong>Marca:</strong> {{ $product->brand?->name ?? 'N/A' }}</p>
        <p class="card-text"><strong>Categoría:</strong> {{ $product->category?->name ?? 'N/A' }}</p>
        <p class="card-text"><strong>Presentación:</strong> {{ $product->presentation?->name ?? 'N/A' }}</p>
        <p class="card-text"><strong>Existencia:</strong> {{ $product->incoming_quantity }}</p>
        <p class="card-text"><strong>Proveedor:</strong> {{ $product->supplier?->name ?? 'N/A' }}</p>
        <p class="card-text"><strong>Precio:</strong> Q {{ number_format($product->price, 2) }}</p>
        <p class="card-text"><strong>Perecedero:</strong> {{ $product->is_perishable ? 'Sí' : 'No' }}</p>
        <p class="card-text"><strong>Fecha de vencimiento:</strong> {{ $product->expiration_date?->format('d/m/Y') ?? 'N/A' }}</p>
        <p class="card-text"><strong>Estado:</strong>
            @if($product->is_active)
                <span class="badge bg-success">Activo</span>
            @else
                <span class="badge bg-secondary">Inactivo</span>
            @endif
        </p>
        <p class="card-text"><strong>Creado:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
        <p class="card-text"><strong>Actualizado:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}</p>
    </div>
</div>
@endsection
