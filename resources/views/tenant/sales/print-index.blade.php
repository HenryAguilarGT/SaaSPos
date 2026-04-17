<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listado de ventas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #111;
            margin: 24px;
        }

        h1, h2, p {
            margin: 0 0 8px;
        }

        .meta {
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #d0d5dd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f2f4f7;
        }

        .text-end {
            text-align: right;
        }

        .actions {
            margin-bottom: 16px;
        }

        .actions button,
        .actions a {
            display: inline-block;
            border: 1px solid #111;
            background: #fff;
            color: #111;
            padding: 8px 12px;
            text-decoration: none;
            margin-right: 8px;
        }

        @media print {
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button type="button" onclick="window.print()">Imprimir</button>
        <a href="{{ route('sales.index', request()->query()) }}">Volver</a>
    </div>

    <h1>{{ $tenant?->trade_name ?: $tenant?->name }}</h1>
    <div class="meta">
        <p><strong>Listado de ventas</strong></p>
        <p><strong>Filtro:</strong>
            @if($filters['period'] === 'day')
                Dia {{ $filters['day'] }}
            @elseif($filters['period'] === 'week')
                Semana {{ $filters['week'] }}
            @elseif($filters['period'] === 'month')
                Mes {{ $filters['month'] }}
            @else
                Todas
            @endif
        </p>
        <p><strong>Generado:</strong> {{ now()->format('d/m/Y h:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Modo</th>
                <th>Estado</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>
                    <td>{{ optional($sale->sale_date)->format('d/m/Y h:i A') }}</td>
                    <td>{{ $sale->customer?->name ?: 'Consumidor Final' }}</td>
                    <td>{{ $sale->invoice_mode === 'fel' ? 'FEL' : 'Local' }}</td>
                    <td>{{ strtoupper($sale->status) }}</td>
                    <td class="text-end">Q {{ number_format($sale->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay ventas para este filtro.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
