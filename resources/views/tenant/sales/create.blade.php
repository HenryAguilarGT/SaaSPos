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

function addItem() {
    const tbody = document.querySelector('#itemsTable tbody');
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <select name="items[${itemCount}][product_id]" class="form-select product-select" onchange="updatePrice(${itemCount})">
                <option value="">Seleccionar</option>
                ${products.map(p => `<option value="${p.id}" data-price="${p.price}">${p.name} - Q${p.price}</option>`).join('')}
            </select>
            <input type="hidden" name="items[${itemCount}][qty]" value="1" class="qty-input">
        </td>
        <td><input type="number" class="form-control" value="1" min="0.01" step="0.01" onchange="updateLineTotal(${itemCount})"></td>
        <td class="unit-price">Q 0.00</td>
        <td class="line-total">Q 0.00</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove(); calculateTotals()">X</button></td>
    `;
    tbody.appendChild(row);
    itemCount++;
}

function updatePrice(index) {
    const row = document.querySelectorAll('#itemsTable tbody tr')[index];
    const select = row.querySelector('.product-select');
    const option = select.options[select.selectedIndex];
    const price = option.dataset.price || 0;
    row.querySelector('.unit-price').textContent = 'Q ' + parseFloat(price).toFixed(2);
    updateLineTotal(index);
}

function updateLineTotal(index) {
    const row = document.querySelectorAll('#itemsTable tbody tr')[index];
    const select = row.querySelector('.product-select');
    const option = select.options[select.selectedIndex];
    const price = parseFloat(option.dataset.price) || 0;
    const qty = parseFloat(row.querySelector('input[type="number"]').value) || 0;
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
        const qty = parseFloat(row.querySelector('input[type="number"]').value) || 0;
        subtotal += price * qty;
    });
    const tax = subtotal * 0.12;
    const total = subtotal + tax;
    document.getElementById('subtotal').textContent = 'Q ' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = 'Q ' + tax.toFixed(2);
    document.getElementById('total').textContent = 'Q ' + total.toFixed(2);
}

addItem();
</script>
@endsection