@extends('layouts.app')
@section('title', 'Editar Producto')
@section('content')
<h1>Editar Producto</h1>
<form method="POST" action="{{ route('products.update', $product) }}">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>SKU</label>
            <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Código de barras</label>
            <input type="text" name="barcode" class="form-control" value="{{ old('barcode', $product->barcode) }}">
        </div>
        <div class="col-md-6 mb-3" id="supplierGroup">
            <label>Proveedor</label>
            <select name="supplier_id" class="form-control">
                <option value="">Seleccione un proveedor</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ (string) old('supplier_id', $product->supplier_id) === (string) $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Marca</label>
            <select name="brand_id" class="form-control">
                <option value="">Seleccione una marca</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ (string) old('brand_id', $product->brand_id) === (string) $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label>Categoría</label>
            <select name="category_id" class="form-control">
                <option value="">Seleccione una categoría</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label>Presentación</label>
            <select name="presentation_id" class="form-control">
                <option value="">Seleccione una presentación</option>
                @foreach($presentations as $presentation)
                    <option value="{{ $presentation->id }}" {{ (string) old('presentation_id', $product->presentation_id) === (string) $presentation->id ? 'selected' : '' }}>
                        {{ $presentation->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Precio</label>
            <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price', $product->price) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Precio de costo</label>
            <input type="number" name="cost_price" step="0.01" class="form-control" value="{{ old('cost_price', $product->cost_price) }}" required>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3" id="incomingQuantityGroup">
            <label>Cantidad entrante</label>
            <input type="number" name="incoming_quantity" step="1" min="0" class="form-control" value="{{ old('incoming_quantity', $product->incoming_quantity) }}">
        </div>
        <div class="col-md-6 mb-3" id="expirationDateGroup">
            <label>Fecha de vencimiento</label>
            <input type="date" name="expiration_date" class="form-control" value="{{ old('expiration_date', optional($product->expiration_date)->format('Y-m-d')) }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="form-check mt-md-4 pt-md-2">
                <input type="checkbox" class="form-check-input" id="is_service" name="is_service" value="1" {{ old('is_service', $product->is_service) ? 'checked' : '' }} onchange="toggleServiceFields()">
                <label class="form-check-label" for="is_service">Es servicio</label>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="form-check mt-md-4 pt-md-2">
                <input type="checkbox" class="form-check-input" id="is_perishable" name="is_perishable" value="1" {{ old('is_perishable', $product->is_perishable) ? 'checked' : '' }} onchange="togglePerishableFields()">
                <label class="form-check-label" for="is_perishable">Es perecedero</label>
            </div>
        </div>
    </div>
    <div class="mb-3">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}> Activo
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

<script>
function toggleServiceFields() {
    const isService = document.getElementById('is_service').checked;
    const quantityInput = document.querySelector('input[name="incoming_quantity"]');
    const supplierInput = document.querySelector('select[name="supplier_id"]');
    const supplierGroup = document.getElementById('supplierGroup');

    quantityInput.disabled = isService;
    supplierInput.disabled = isService;
    supplierGroup.style.display = isService ? 'none' : 'block';

    if (isService) {
        quantityInput.value = 0;
        supplierInput.value = '';
    }

    toggleSupplierRequirement();
}

function togglePerishableFields() {
    const isPerishable = document.getElementById('is_perishable').checked;
    const expirationGroup = document.getElementById('expirationDateGroup');
    const expirationInput = document.querySelector('input[name="expiration_date"]');

    expirationGroup.style.display = isPerishable ? 'block' : 'none';
    expirationInput.disabled = !isPerishable;

    if (!isPerishable) {
        expirationInput.value = '';
    }
}

function toggleSupplierRequirement() {
    const isService = document.getElementById('is_service').checked;
    const incomingQuantity = Number(document.querySelector('input[name="incoming_quantity"]').value || 0);
    const supplierInput = document.querySelector('select[name="supplier_id"]');

    supplierInput.required = !isService && incomingQuantity > 0;
}

document.addEventListener('DOMContentLoaded', function () {
    toggleServiceFields();
    togglePerishableFields();
    document.querySelector('input[name="incoming_quantity"]').addEventListener('input', toggleSupplierRequirement);
});
</script>
@endsection
