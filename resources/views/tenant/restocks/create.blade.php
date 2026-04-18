@extends('layouts.app')
@section('title', 'Nueva Recompra')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Nueva Recompra</h1>
    <a href="{{ route('restocks.index') }}" class="btn btn-secondary">Volver a Recompras</a>
</div>

<form method="POST" action="{{ route('restocks.store') }}">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Producto</label>
            <select name="product_id" id="product_id" class="form-control" required>
                <option value="">Seleccione un producto</option>
                @foreach($products as $product)
                    <option
                        value="{{ $product->id }}"
                        data-cost-price="{{ $product->cost_price }}"
                        data-sale-price="{{ $product->price }}"
                        data-stock="{{ $product->incoming_quantity }}"
                        data-supplier-id="{{ $product->supplier_id }}"
                        {{ (string) old('product_id', $selectedProduct?->id) === (string) $product->id ? 'selected' : '' }}
                    >
                        {{ $product->name }} (Stock: {{ $product->incoming_quantity }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Proveedor de esta compra</label>
            <select name="supplier_id" id="supplier_id" class="form-control" required>
                <option value="">Seleccione un proveedor</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ (string) old('supplier_id') === (string) $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Cantidad a ingresar</label>
            <input type="number" name="quantity" min="1" step="1" class="form-control" value="{{ old('quantity', 1) }}" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Costo unitario de compra</label>
            <input type="number" name="unit_cost_price" id="unit_cost_price" min="0" step="0.01" class="form-control" value="{{ old('unit_cost_price') }}" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Precio de venta sugerido</label>
            <input type="number" name="unit_sale_price" id="unit_sale_price" min="0" step="0.01" class="form-control" value="{{ old('unit_sale_price') }}" required>
        </div>
    </div>

    <div class="mb-3">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="update_cost_price" name="update_cost_price" value="1" {{ old('update_cost_price') ? 'checked' : '' }}>
            <label class="form-check-label" for="update_cost_price">Actualizar precio de costo del producto</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="update_sale_price" name="update_sale_price" value="1" {{ old('update_sale_price') ? 'checked' : '' }}>
            <label class="form-check-label" for="update_sale_price">Actualizar precio de venta del producto</label>
        </div>
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="update_supplier" name="update_supplier" value="1" {{ old('update_supplier', 1) ? 'checked' : '' }}>
            <label class="form-check-label" for="update_supplier">Reasignar proveedor del producto</label>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Fecha de recompra</label>
            <input type="datetime-local" name="restocked_at" class="form-control" value="{{ old('restocked_at', now()->format('Y-m-d\TH:i')) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Stock actual</label>
            <input type="text" id="current_stock" class="form-control" value="{{ $selectedProduct?->incoming_quantity ?? 0 }}" disabled>
        </div>
    </div>

    <div class="mb-3">
        <label>Notas</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Guardar Recompra</button>
    <a href="{{ route('restocks.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

<script>
function syncProductDefaults() {
    const productSelect = document.getElementById('product_id');
    const option = productSelect.options[productSelect.selectedIndex];

    if (!option || !option.value) {
        document.getElementById('current_stock').value = '0';
        return;
    }

    document.getElementById('current_stock').value = option.dataset.stock || '0';

    if (!document.querySelector('input[name="unit_cost_price"]').value) {
        document.getElementById('unit_cost_price').value = option.dataset.costPrice || '';
    }

    if (!document.querySelector('input[name="unit_sale_price"]').value) {
        document.getElementById('unit_sale_price').value = option.dataset.salePrice || '';
    }

    const supplierSelect = document.getElementById('supplier_id');
    if (!supplierSelect.value && option.dataset.supplierId) {
        supplierSelect.value = option.dataset.supplierId;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('product_id').addEventListener('change', syncProductDefaults);
    syncProductDefaults();
});
</script>
@endsection
