@extends('layouts.app')
@section('title', 'Nueva Venta')
@section('content')
<h1>Nueva Venta</h1>
<form method="POST" action="{{ route('sales.store') }}" id="saleForm">
    @csrf

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-xl-5 col-lg-5">
                    <label for="customerSelect" class="form-label">Cliente</label>
                    <select name="customer_id" id="customerSelect" class="form-select">
                        <option value="">Consumidor Final</option>
                        @foreach($customers as $customer)
                            <option
                                value="{{ $customer->id }}"
                                data-name="{{ $customer->name }}"
                                data-nit="{{ $customer->nit }}"
                                data-address="{{ $customer->address }}"
                                @selected(old('customer_id') == $customer->id)
                            >
                                {{ $customer->name }}{{ $customer->nit ? ' (' . $customer->nit . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <label for="customerNitLookup" class="form-label">NIT</label>
                    <input
                        type="text"
                        id="customerNitLookup"
                        class="form-control"
                        value="{{ old('customer_nit') }}"
                        placeholder="Buscar cliente por NIT"
                    >
                </div>
                <div class="col-xl-1 col-lg-3 d-grid">
                    <button type="button" class="btn btn-outline-primary" id="customerNitLookupButton">Buscar NIT</button>
                </div>
                <div class="col-xl-2 col-lg-12">
                    <label class="form-label d-block">Tipo de Venta</label>
                    <div class="pt-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="invoice_mode" id="local" value="local_only" {{ old('invoice_mode', 'local_only') === 'local_only' ? 'checked' : '' }}>
                            <label class="form-check-label" for="local">Venta Local</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="invoice_mode" id="fel" value="fel" {{ old('invoice_mode') === 'fel' ? 'checked' : '' }}>
                            <label class="form-check-label" for="fel">Factura FEL</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-12">
                    <div id="customerLookupStatus" class="small text-muted">
                        Selecciona un cliente guardado o busca uno por NIT sin enviar la venta.
                    </div>
                </div>
            </div>

            <input type="hidden" name="customer_nit" id="customerNitHidden" value="{{ old('customer_nit') }}">

            <div id="customerManualFields" class="row g-3 mt-1" style="display: none;">
                <div class="col-lg-6">
                    <label for="customerNameManual" class="form-label">Nombre del cliente</label>
                    <input
                        type="text"
                        name="customer_name"
                        id="customerNameManual"
                        class="form-control"
                        value="{{ old('customer_name') }}"
                        placeholder="Nombre para facturar"
                    >
                </div>
                <div class="col-lg-6">
                    <label for="customerAddressManual" class="form-label">Dirección</label>
                    <input
                        type="text"
                        name="customer_address"
                        id="customerAddressManual"
                        class="form-control"
                        value="{{ old('customer_address') }}"
                        placeholder="Dirección del cliente"
                    >
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-7">
            <label for="barcodeInput" class="form-label">Buscar por código de barras</label>
            <div class="input-group">
                <input id="barcodeInput" type="text" class="form-control" placeholder="Escanear o ingresar código de barras">
                <button type="button" class="btn btn-primary" id="barcodeAddButton">Agregar</button>
            </div>
            <small class="text-muted">Escanea o ingresa el código manualmente. Si el producto ya existe en la venta, se suma la cantidad.</small>
            <div id="barcodeStatus" class="small mt-2 text-muted"></div>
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
    <button type="button" class="btn btn-secondary mb-3" id="addItemButton">+ Agregar Producto</button>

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

@php
    $productCatalog = $products->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'barcode' => $product->barcode,
            'price' => (float) $product->price,
            'is_service' => (bool) $product->is_service,
        ];
    })->values();
@endphp

<script>
const products = @json($productCatalog);

const customerLookupUrl = @json(route('sales.customer-lookup'));
const customerSelect = document.getElementById('customerSelect');
const customerNitLookup = document.getElementById('customerNitLookup');
const customerNitHidden = document.getElementById('customerNitHidden');
const customerNameManual = document.getElementById('customerNameManual');
const customerAddressManual = document.getElementById('customerAddressManual');
const customerManualFields = document.getElementById('customerManualFields');
const customerLookupStatus = document.getElementById('customerLookupStatus');
const barcodeInput = document.getElementById('barcodeInput');
const barcodeStatus = document.getElementById('barcodeStatus');
const itemsTableBody = document.querySelector('#itemsTable tbody');
let itemCount = 0;

function renderProductOptions(selectedProductId = '') {
    return `
        <option value="">Seleccionar</option>
        ${products.map((product) => `
            <option
                value="${product.id}"
                data-price="${product.price}"
                data-is-service="${product.is_service ? 1 : 0}"
                data-barcode="${product.barcode || ''}"
                data-sku="${product.sku || ''}"
                ${String(selectedProductId) === String(product.id) ? 'selected' : ''}
            >
                ${product.name}${product.is_service ? ' (Servicio)' : ''}${product.barcode ? ' [' + product.barcode + ']' : ''}${product.sku ? ' {' + product.sku + '}' : ''} - Q${Number(product.price).toFixed(2)}
            </option>
        `).join('')}
    `;
}

function addItem(product = null) {
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <select name="items[${itemCount}][product_id]" class="form-select product-select">
                ${renderProductOptions(product ? product.id : '')}
            </select>
        </td>
        <td>
            <input type="number" name="items[${itemCount}][qty]" class="form-control qty-input" value="1" min="0.01" step="0.01">
        </td>
        <td class="unit-price">Q 0.00</td>
        <td class="line-total">Q 0.00</td>
        <td><button type="button" class="btn btn-danger btn-sm remove-item-button">X</button></td>
    `;

    itemsTableBody.appendChild(row);

    const select = row.querySelector('.product-select');
    const qtyInput = row.querySelector('.qty-input');

    select.addEventListener('change', () => updatePrice(select));
    qtyInput.addEventListener('input', () => updateLineTotal(qtyInput));
    row.querySelector('.remove-item-button').addEventListener('click', () => removeItem(row));

    if (product) {
        updatePrice(select);
    } else {
        calculateTotals();
    }

    itemCount++;
    return row;
}

function updatePrice(select) {
    const row = select.closest('tr');
    const option = select.options[select.selectedIndex];
    const price = parseFloat(option?.dataset.price || 0);
    const isService = option?.dataset.isService === '1';
    const qtyInput = row.querySelector('.qty-input');

    row.querySelector('.unit-price').textContent = 'Q ' + price.toFixed(2);

    if (isService) {
        qtyInput.value = 1;
        qtyInput.readOnly = true;
    } else {
        qtyInput.readOnly = false;
        if ((parseFloat(qtyInput.value) || 0) <= 0) {
            qtyInput.value = 1;
        }
    }

    updateLineTotal(qtyInput);
}

function updateLineTotal(input) {
    const row = input.closest('tr');
    const select = row.querySelector('.product-select');
    const option = select.options[select.selectedIndex];
    const price = parseFloat(option?.dataset.price || 0);
    const qty = parseFloat(input.value) || 0;
    const total = price * qty;
    row.querySelector('.line-total').textContent = 'Q ' + total.toFixed(2);
    calculateTotals();
}

function calculateTotals() {
    let subtotal = 0;

    document.querySelectorAll('#itemsTable tbody tr').forEach((row) => {
        const select = row.querySelector('.product-select');
        const option = select.options[select.selectedIndex];
        const price = parseFloat(option?.dataset.price || 0);
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        subtotal += price * qty;
    });

    const tax = subtotal * 0.12;
    const total = subtotal + tax;

    document.getElementById('subtotal').textContent = 'Q ' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = 'Q ' + tax.toFixed(2);
    document.getElementById('total').textContent = 'Q ' + total.toFixed(2);
}

function removeItem(row) {
    row.remove();
    calculateTotals();

    if (!itemsTableBody.querySelector('tr')) {
        addItem();
    }
}

function normalizeLookupValue(value) {
    return String(value || '').trim().toUpperCase();
}

function findProductByCode(code) {
    const normalizedCode = normalizeLookupValue(code);

    return products.find((product) => {
        return normalizeLookupValue(product.barcode) === normalizedCode
            || normalizeLookupValue(product.sku) === normalizedCode;
    });
}

function findExistingProductRow(productId) {
    return Array.from(itemsTableBody.querySelectorAll('tr')).find((row) => {
        const select = row.querySelector('.product-select');
        return String(select.value) === String(productId);
    });
}

function findEmptyProductRow() {
    return Array.from(itemsTableBody.querySelectorAll('tr')).find((row) => {
        const select = row.querySelector('.product-select');
        return !select.value;
    });
}

function setBarcodeStatus(message, type = 'muted') {
    barcodeStatus.className = `small mt-2 text-${type}`;
    barcodeStatus.textContent = message;
}

function addItemByBarcode() {
    const barcode = barcodeInput.value.trim();

    if (!barcode) {
        setBarcodeStatus('Ingresa o escanea un código para agregar el producto.', 'muted');
        return;
    }

    const product = findProductByCode(barcode);
    if (!product) {
        setBarcodeStatus('Producto no encontrado para el código ingresado.', 'danger');
        return;
    }

    const existingRow = findExistingProductRow(product.id);
    if (existingRow) {
        const qtyInput = existingRow.querySelector('.qty-input');
        if (!product.is_service) {
            qtyInput.value = (parseFloat(qtyInput.value) || 0) + 1;
        }
        updateLineTotal(qtyInput);
    } else {
        const emptyRow = findEmptyProductRow();
        if (emptyRow) {
            const select = emptyRow.querySelector('.product-select');
            select.value = String(product.id);
            updatePrice(select);
        } else {
            addItem(product);
        }
    }

    barcodeInput.value = '';
    barcodeInput.focus();
    setBarcodeStatus(`Producto agregado: ${product.name}`, 'success');
}

function setCustomerStatus(message, type = 'muted') {
    customerLookupStatus.className = `small pt-2 text-${type}`;
    customerLookupStatus.textContent = message;
}

function showManualCustomerFields(show) {
    customerManualFields.style.display = show ? '' : 'none';
    customerNameManual.required = show;
}

function applyLocalCustomerSelection() {
    const option = customerSelect.options[customerSelect.selectedIndex];

    if (!customerSelect.value) {
        if (!customerNitLookup.value.trim()) {
            customerNitHidden.value = '';
        }
        showManualCustomerFields(false);
        setCustomerStatus('Se usará Consumidor Final si no seleccionas o buscas otro cliente.', 'muted');
        return;
    }

    customerNitLookup.value = option.dataset.nit || '';
    customerNitHidden.value = option.dataset.nit || '';
    customerNameManual.value = option.dataset.name || '';
    customerAddressManual.value = option.dataset.address || '';
    showManualCustomerFields(false);
    setCustomerStatus('Cliente guardado seleccionado.', 'success');
}

function clearCustomerSelectionKeepNit() {
    customerSelect.value = '';
    showManualCustomerFields(true);
}

async function lookupCustomerByNit() {
    const nit = customerNitLookup.value.trim();

    if (!nit) {
        setCustomerStatus('Ingresa un NIT antes de buscar.', 'warning');
        customerNitLookup.focus();
        return;
    }

    setCustomerStatus('Buscando cliente...', 'muted');

    try {
        const response = await fetch(`${customerLookupUrl}?nit=${encodeURIComponent(nit)}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        const payload = await response.json();

        if (!response.ok) {
            clearCustomerSelectionKeepNit();
            customerNitHidden.value = nit;
            customerNameManual.value = '';
            customerAddressManual.value = '';
            setCustomerStatus(payload.message || 'No se pudo validar el NIT.', 'danger');
            return;
        }

        customerNitHidden.value = payload.customer?.nit || nit;

        if (payload.found && payload.customer?.id) {
            customerSelect.value = String(payload.customer.id);
            customerNameManual.value = payload.customer.name || '';
            customerAddressManual.value = payload.customer.address || '';
            showManualCustomerFields(false);
            setCustomerStatus(payload.message || 'Cliente encontrado.', 'success');
            return;
        }

        clearCustomerSelectionKeepNit();
        customerNameManual.value = payload.customer?.name || '';
        customerAddressManual.value = payload.customer?.address || '';
        setCustomerStatus(payload.message || 'NIT válido.', 'success');
    } catch (error) {
        clearCustomerSelectionKeepNit();
        customerNitHidden.value = nit;
        setCustomerStatus('Ocurrió un error al consultar el NIT.', 'danger');
    }
}

function removeEmptyRowsBeforeSubmit() {
    Array.from(itemsTableBody.querySelectorAll('tr')).forEach((row) => {
        const select = row.querySelector('.product-select');
        if (!select.value) {
            row.remove();
        }
    });
}

document.getElementById('barcodeAddButton').addEventListener('click', addItemByBarcode);
document.getElementById('addItemButton').addEventListener('click', () => addItem());
document.getElementById('customerNitLookupButton').addEventListener('click', lookupCustomerByNit);
customerSelect.addEventListener('change', applyLocalCustomerSelection);

barcodeInput.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        event.preventDefault();
        addItemByBarcode();
    }
});

customerNitLookup.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        event.preventDefault();
        lookupCustomerByNit();
    }
});

document.getElementById('saleForm').addEventListener('submit', (event) => {
    removeEmptyRowsBeforeSubmit();

    if (!itemsTableBody.querySelector('tr')) {
        event.preventDefault();
        setBarcodeStatus('Agrega al menos un producto antes de guardar la venta.', 'danger');
        return;
    }

    if (!customerSelect.value && customerNitHidden.value && !customerNameManual.value.trim()) {
        event.preventDefault();
        setCustomerStatus('Completa el nombre del cliente encontrado por NIT antes de guardar.', 'warning');
    }
});

addItem();
applyLocalCustomerSelection();

if (customerNitHidden.value && !customerSelect.value) {
    showManualCustomerFields(true);
}
</script>
@endsection
