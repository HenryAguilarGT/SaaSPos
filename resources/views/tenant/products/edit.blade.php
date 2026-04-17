@extends('layouts.app')
@section('title', 'Editar Producto')
@section('content')
<h1>Editar Producto</h1>
<form method="POST" action="{{ route('products.update', $product) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="is_service" name="is_service" value="1" {{ $product->is_service ? 'checked' : '' }} onchange="toggleServiceFields()">
        <label class="form-check-label" for="is_service">Es servicio</label>
    </div>
    <div class="mb-3">
        <label>SKU</label>
        <input type="text" name="sku" class="form-control" value="{{ $product->sku }}">
    </div>
    <div class="mb-3">
        <label>Código de barras</label>
        <input type="text" name="barcode" class="form-control" value="{{ $product->barcode }}">
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" name="price" step="0.01" class="form-control" value="{{ $product->price }}" required>
    </div>
    <div class="mb-3">
        <label>Precio de costo</label>
        <input type="number" name="cost_price" step="0.01" class="form-control" value="{{ $product->cost_price }}" required>
    </div>
    <div class="mb-3" id="incomingQuantityGroup">
        <label>Cantidad entrante</label>
        <input type="number" name="incoming_quantity" step="1" min="0" class="form-control" value="{{ $product->incoming_quantity }}">
    </div>
    <div class="mb-3">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}> Activo
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

<script>
function toggleServiceFields() {
    const isService = document.getElementById('is_service').checked;
    const quantityInput = document.querySelector('input[name="incoming_quantity"]');
    quantityInput.disabled = isService;
    if (isService) {
        quantityInput.value = 0;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    toggleServiceFields();
});
</script>
@endsection