@extends('layouts.app')
@section('title', 'Recompras')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Recompras</h1>
    <a href="{{ route('restocks.create') }}" class="btn btn-primary">Nueva Recompra</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Producto</th>
            <th>Proveedor</th>
            <th>Cantidad</th>
            <th>Costo compra</th>
            <th>Precio venta</th>
            <th>Cambios aplicados</th>
            <th>Registrado por</th>
        </tr>
    </thead>
    <tbody>
        @forelse($restocks as $restock)
        <tr>
            <td>{{ $restock->restocked_at->format('d/m/Y H:i') }}</td>
            <td>{{ $restock->product->name }}</td>
            <td>{{ $restock->supplier->name }}</td>
            <td>{{ $restock->quantity }}</td>
            <td>Q {{ number_format($restock->unit_cost_price, 2) }}</td>
            <td>Q {{ number_format($restock->unit_sale_price, 2) }}</td>
            <td>
                {{ collect([
                    $restock->updated_cost_price ? 'Costo' : null,
                    $restock->updated_sale_price ? 'Venta' : null,
                    $restock->updated_supplier ? 'Proveedor' : null,
                ])->filter()->implode(', ') ?: 'Solo stock' }}
            </td>
            <td>{{ $restock->user?->name ?? 'N/A' }}</td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center">No hay recompras registradas</td></tr>
        @endforelse
    </tbody>
</table>

{{ $restocks->links() }}
@endsection
