<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factura Venta #{{ $sale->id }}</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 3mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Courier New", Courier, monospace;
            font-size: 12px;
            line-height: 1.35;
            color: #000;
            background: #fff;
        }

        .ticket {
            width: 74mm;
            margin: 0 auto;
            padding: 2mm 0;
        }

        .center {
            text-align: center;
        }

        .muted {
            color: #444;
        }

        .separator {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }

        .row span:last-child {
            text-align: right;
            white-space: nowrap;
        }

        .item {
            margin-bottom: 6px;
        }

        .item-name {
            font-weight: 700;
            word-break: break-word;
        }

        .totals .row {
            margin-bottom: 3px;
        }

        .totals .grand-total {
            font-size: 14px;
            font-weight: 700;
        }

        .footer {
            margin-top: 10px;
        }

        .print-actions {
            width: 74mm;
            margin: 12px auto;
            display: flex;
            gap: 8px;
        }

        .print-actions button,
        .print-actions a {
            flex: 1;
            border: 1px solid #111;
            background: #fff;
            color: #111;
            padding: 8px 10px;
            font: inherit;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        @media print {
            .print-actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    @php
        $doc = $sale->electronicDocuments->first();
        $tenant = $sale->tenant;
    @endphp

    <div class="print-actions">
        <button type="button" onclick="window.print()">Imprimir</button>
        <a href="{{ route('sales.show', $sale) }}">Volver</a>
    </div>

    <main class="ticket">
        <div class="center">
            <div><strong>{{ $tenant?->trade_name ?: $tenant?->name }}</strong></div>
            @if($tenant?->legal_name && $tenant?->legal_name !== ($tenant?->trade_name ?: $tenant?->name))
                <div>{{ $tenant->legal_name }}</div>
            @endif
            @if($tenant?->address)
                <div>{{ $tenant->address }}</div>
            @endif
            @if($tenant?->phone)
                <div>Tel: {{ $tenant->phone }}</div>
            @endif
            <div>NIT: {{ $tenant?->nit ?: 'CF' }}</div>
        </div>

        <div class="separator"></div>

        <div class="center">
            <div><strong>{{ $sale->invoice_mode === 'fel' ? 'FACTURA' : 'TICKET DE VENTA' }}</strong></div>
            <div>No. {{ $sale->id }}</div>
            <div>{{ optional($sale->sale_date)->format('d/m/Y h:i A') }}</div>
        </div>

        <div class="separator"></div>

        <div>
            <div><strong>Cliente:</strong> {{ $sale->customer?->name ?: 'Consumidor Final' }}</div>
            <div><strong>NIT:</strong> {{ $sale->customer?->nit ?: 'CF' }}</div>
            @if($sale->customer?->address)
                <div><strong>Dir:</strong> {{ $sale->customer->address }}</div>
            @endif
        </div>

        @if($doc && $doc->isCertified())
            <div class="separator"></div>
            <div>
                <div><strong>Documento FEL</strong></div>
                @if($doc->series)<div>Serie: {{ $doc->series }}</div>@endif
                @if($doc->number)<div>No: {{ $doc->number }}</div>@endif
                @if($doc->uuid)<div class="muted">UUID: {{ $doc->uuid }}</div>@endif
            </div>
        @endif

        <div class="separator"></div>

        <div>
            @foreach($sale->items as $item)
                <div class="item">
                    <div class="item-name">{{ $item->description }}</div>
                    <div class="row">
                        <span>{{ rtrim(rtrim(number_format($item->qty, 2, '.', ''), '0'), '.') }} x Q {{ number_format($item->unit_price, 2) }}</span>
                        <span>Q {{ number_format($item->line_total, 2) }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="separator"></div>

        <div class="totals">
            <div class="row">
                <span>Subtotal</span>
                <span>Q {{ number_format($sale->subtotal, 2) }}</span>
            </div>
            <div class="row">
                <span>IVA 12%</span>
                <span>Q {{ number_format($sale->tax_amount, 2) }}</span>
            </div>
            <div class="row grand-total">
                <span>Total</span>
                <span>Q {{ number_format($sale->total, 2) }}</span>
            </div>
        </div>

        <div class="separator"></div>

        <div class="footer center">
            <div>Estado: {{ strtoupper($sale->status) }}</div>
            <div>Gracias por su compra</div>
        </div>
    </main>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
