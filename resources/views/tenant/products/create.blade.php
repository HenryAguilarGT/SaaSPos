@extends('layouts.app')
@section('title', 'Nuevo Producto')
@section('content')
<h1>Nuevo Producto</h1>
<form method="POST" action="{{ route('products.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" required>
    </div>
        <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="is_service" name="is_service" value="1" onchange="toggleServiceFields()">
        <label class="form-check-label" for="is_service">Es servicio</label>
    </div>
    <div class="mb-3">
        <label>SKU</label>
        <input type="text" name="sku" class="form-control">
    </div>
    <div class="mb-3">
        <label>Código de barras</label>
        <input type="text" name="barcode" class="form-control">
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" name="price" step="0.01" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Precio de costo</label>
        <input type="number" name="cost_price" step="0.01" class="form-control" value="0.00" required>
    </div>
    <div class="mb-3" id="incomingQuantityGroup">
        <label>Cantidad entrante</label>
        <input type="number" name="incoming_quantity" step="1" min="0" class="form-control" value="0">
    </div>
    <button type="submit" class="btn btn-primary">Crear</button>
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
</script>
@endsection