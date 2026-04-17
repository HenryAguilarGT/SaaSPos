@extends('layouts.app')
@section('title', 'Nueva Venta')
@section('content')
<h1>Nueva Venta</h1>
<form method="POST" action="{{ route('sales.store') }}" id="saleForm">
    @csrf
    <div class="row mb-4">
        <div class="col-md-6">
            <label>Cliente</label>
            <select name="customer_id" class="form-select">
                <option value="">Consumidor Final</option>
                @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->nit }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label>Tipo de Venta</label>
            <div class="mt-2">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="invoice_mode" id="local" value="local_only" checked>
                    <label class="form-check-label" for="local">Venta Local</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="invoice_mode" id="fel" value="fel">
                    <label class="form-check-label" for="fel">Factura FEL</label>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <label>Buscar por código de barras</label>
            <div class="input-group">
                <input id="barcodeInput" type="text" class="form-control" placeholder="Escanear o ingresar código de barras" onkeydown="if (event.key === 'Enter') { event.preventDefault(); addItemByBarcode(); }">
                <button type="button" class="btn btn-primary" onclick="addItemByBarcode()">Agregar</button>
            </div>
            <small class="text-muted">Escanea o ingresa el código manualmente.</small>
        </div>
    </div>

    <h5>Productos</h5>
    <table class="table" id="itemsTable">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <button type="button" class="btn btn-secondary mb-3" onclick="addItem()">+ Agregar Producto</button>

    <div class="row">
        <div class="col-md-4 offset-md-8">
            <table class="table">
                <tr><td>Subtotal</td><td id="subtotal">Q 0.00</td></tr>
                <tr><td>IVA (12%)</td><td id="tax">Q 0.00</td></tr>
                <tr><td><strong>Total</strong></td><td><strong id="total">Q 0.00</strong></td></tr>
            </table>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-lg">Guardar Venta</button>
    <a href="{{ route('sales.index') }}" class="btn btn-secondary btn-lg">Cancelar</a>
</form>

<script>
const products = @json($products);
let itemCount = 0;

function addItem(product = null) {
    const tbody = document.querySelector('#itemsTable tbody');
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <select name="items[${itemCount}][product_id]" class="form-select product-select" onchange="updatePrice(this)">
                <option value="">Seleccionar</option>
                ${products.map(p => `<option value="${p.id}" data-price="${p.price}" data-is-service="${p.is_service ? 1 : 0}" data-barcode="${p.barcode || ''}">${p.name}${p.is_service ? ' (Servicio)' : ''}${p.barcode ? ' [' + p.barcode + ']' : ''} - Q${p.price}</option>`).join('')}
            </select>
        </td>
        <td><input type="number" name="items[${itemCount}][qty]" class="form-control qty-input" value="1" min="0.01" step="0.01" onchange="updateLineTotal(this)"></td>
        <td class="unit-price">Q 0.00</td>
        <td class="line-total">Q 0.00</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this)">X</button></td>
    `;
    tbody.appendChild(row);

    if (product) {
        const select = row.querySelector('.product-select');
        select.value = product.id;
        updatePrice(select);
    }

    itemCount++;
}

function updatePrice(select) {
    const row = select.closest('tr');
    const option = select.options[select.selectedIndex];
    const price = parseFloat(option.dataset.price) || 0;
    const isService = option.dataset.isService === '1';
    const qtyInput = row.querySelector('.qty-input');

    row.querySelector('.unit-price').textContent = 'Q ' + price.toFixed(2);

    if (isService) {
        qtyInput.value = 1;
        qtyInput.readOnly = true;
    } else {
        qtyInput.readOnly = false;
        if (parseFloat(qtyInput.value) <= 0) {
            qtyInput.value = 1;
        }
    }

    updateLineTotal(qtyInput);
}

function updateLineTotal(input) {
    const row = input.closest('tr');
    const select = row.querySelector('.product-select');
    const option = select.options[select.selectedIndex];
    const price = parseFloat(option.dataset.price) || 0;
    const qty = parseFloat(input.value) || 0;
    const total = price * qty;
    row.querySelector('.line-total').textContent = 'Q ' + total.toFixed(2);
    calculateTotals();
}

function calculateTotals() {
    let subtotal = 0;
    document.querySelectorAll('#itemsTable tbody tr').forEach(row => {
        const select = row.querySelector('.product-select');
        const option = select.options[select.selectedIndex];
        const price = parseFloat(option.dataset.price) || 0;
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        subtotal += price * qty;
    });
    const tax = subtotal * 0.12;
    const total = subtotal + tax;
    document.getElementById('subtotal').textContent = 'Q ' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = 'Q ' + tax.toFixed(2);
    document.getElementById('total').textContent = 'Q ' + total.toFixed(2);
}

function addItemByBarcode() {
    const barcode = document.getElementById('barcodeInput').value.trim();
    if (!barcode) {
        return;
    }

    const product = products.find(p => p.barcode === barcode || p.sku === barcode);
    if (!product) {
        alert('Producto no encontrado para el código ingresado.');
        return;
    }

    const existingRow = Array.from(document.querySelectorAll('#itemsTable tbody tr')).find(row => {
        const select = row.querySelector('.product-select');
        return select.value == product.id;
    });

    if (existingRow) {
        const qtyInput = existingRow.querySelector('.qty-input');
        if (!product.is_service) {
            qtyInput.value = parseFloat(qtyInput.value || 0) + 1;
        }
        updateLineTotal(qtyInput);
    } else {
        addItem(product);
    }

    document.getElementById('barcodeInput').value = '';
}

function removeItem(button) {
    button.closest('tr').remove();
    calculateTotals();
}

addItem();
</script>
@endsection