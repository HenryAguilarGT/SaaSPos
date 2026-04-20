@extends('layouts.app')
@section('title', 'Recompras')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Recompras</h1>
    <a href="{{ route('restocks.create') }}" class="btn btn-primary">Nueva Recompra</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('restocks.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label for="day" class="form-label">Día</label>
                <input
                    type="number"
                    min="1"
                    max="31"
                    name="day"
                    id="day"
                    class="form-control"
                    value="{{ $day }}"
                    placeholder="Ej. 19"
                >
            </div>
            <div class="col-12 col-md-4">
                <label for="date" class="form-label">Fecha</label>
                <input
                    type="date"
                    name="date"
                    id="date"
                    class="form-control"
                    value="{{ $date }}"
                >
            </div>
            <div class="col-12 col-md-3">
                <label for="month" class="form-label">Mes</label>
                <input
                    type="month"
                    name="month"
                    id="month"
                    class="form-control"
                    value="{{ $month }}"
                >
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </form>

        @if($day || $date || $month)
            <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
                <span class="text-muted small">Filtros activos:</span>
                @if($day)
                    <span class="badge bg-light text-dark border">Día: {{ $day }}</span>
                @endif
                @if($date)
                    <span class="badge bg-light text-dark border">Fecha: {{ \Illuminate\Support\Carbon::parse($date)->format('d/m/Y') }}</span>
                @endif
                @if($month)
                    <span class="badge bg-light text-dark border">Mes: {{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</span>
                @endif
                <a href="{{ route('restocks.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
        @endif
    </div>
</div>

<div class="d-none d-md-block">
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
</div>

<div class="d-md-none">
    @forelse($restocks as $restock)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-1">{{ $restock->product->name }}</h5>
            <small class="text-muted d-block mb-3">{{ $restock->restocked_at->format('d/m/Y H:i') }}</small>
            <p class="mb-1"><strong>Proveedor:</strong> {{ $restock->supplier->name }}</p>
            <p class="mb-1"><strong>Cantidad:</strong> {{ $restock->quantity }}</p>
            <p class="mb-1"><strong>Costo compra:</strong> Q {{ number_format($restock->unit_cost_price, 2) }}</p>
            <p class="mb-1"><strong>Precio venta:</strong> Q {{ number_format($restock->unit_sale_price, 2) }}</p>
            <p class="mb-1"><strong>Cambios:</strong>
                {{ collect([
                    $restock->updated_cost_price ? 'Costo' : null,
                    $restock->updated_sale_price ? 'Venta' : null,
                    $restock->updated_supplier ? 'Proveedor' : null,
                ])->filter()->implode(', ') ?: 'Solo stock' }}
            </p>
            <p class="mb-0"><strong>Registrado por:</strong> {{ $restock->user?->name ?? 'N/A' }}</p>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay recompras registradas</div>
    </div>
    @endforelse
</div>

{{ $restocks->links() }}
@endsection
