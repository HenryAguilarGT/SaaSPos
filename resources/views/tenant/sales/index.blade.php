@extends('layouts.app')
@section('title', 'Ventas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Ventas</h1>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">Nueva Venta</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Total</th>
            <th>Modo</th>
            <th>Estado FEL</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($sales as $sale)
        <tr>
            <td>{{ $sale->id }}</td>
            <td>{{ $sale->sale_date }}</td>
            <td>{{ $sale->customer?->name ?: 'Consumidor Final' }}</td>
            <td>Q {{ number_format($sale->total, 2) }}</td>
            <td>
                @if($sale->invoice_mode === 'fel')
                    <span class="badge bg-info">FEL</span>
                @else
                    <span class="badge bg-secondary">Local</span>
                @endif
            </td>
            <td>
                @if($sale->electronicDocuments->count())
                    @php $doc = $sale->electronicDocuments->first() @endphp
                    @switch($doc->status)
                        @case('certified')
                            <span class="badge bg-success">Certificado</span>
                            @break
                        @case('pending')
                            <span class="badge bg-warning">Pendiente</span>
                            @break
                        @case('failed')
                            <span class="badge bg-danger">Fallido</span>
                            @break
                    @endswitch
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
            <td>
                <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info">Ver</a>
                <a href="{{ route('sales.print', $sale) }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary">Imprimir</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">No hay ventas</td></tr>
        @endforelse
    </tbody>
</table>

{{ $sales->links() }}
@endsection
