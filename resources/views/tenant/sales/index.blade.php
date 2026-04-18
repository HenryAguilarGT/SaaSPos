@extends('layouts.app')
@section('title', 'Ventas')
@section('content')
@php
    $sortIcon = function (string $column) use ($filters) {
        if ($filters['sort_by'] !== $column) {
            return '↕';
        }

        return $filters['sort_dir'] === 'asc' ? '↑' : '↓';
    };

    $sortUrl = function (string $column) use ($filters) {
        $nextDirection = 'asc';

        if ($filters['sort_by'] === $column) {
            $nextDirection = $filters['sort_dir'] === 'asc' ? 'desc' : 'asc';
        }

        return route('sales.index', array_merge(request()->query(), [
            'sort_by' => $column,
            'sort_dir' => $nextDirection,
        ]));
    };
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Ventas</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('sales.print-index', request()->query()) }}" target="_blank" rel="noopener" class="btn btn-secondary">Imprimir listado</a>
        <a href="{{ route('sales.create') }}" class="btn btn-primary">Nueva Venta</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('sales.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="period" class="form-label">Filtrar por</label>
                <select name="period" id="period" class="form-select">
                    <option value="all" {{ $filters['period'] === 'all' ? 'selected' : '' }}>Todas</option>
                    <option value="day" {{ $filters['period'] === 'day' ? 'selected' : '' }}>Día</option>
                    <option value="week" {{ $filters['period'] === 'week' ? 'selected' : '' }}>Semana</option>
                    <option value="month" {{ $filters['period'] === 'month' ? 'selected' : '' }}>Mes</option>
                </select>
            </div>

            <div class="col-md-3 period-field" data-period-field="day">
                <label for="day" class="form-label">Día</label>
                <input type="date" name="day" id="day" class="form-control" value="{{ $filters['day'] }}">
            </div>

            <div class="col-md-3 period-field" data-period-field="week">
                <label for="week" class="form-label">Semana</label>
                <input type="week" name="week" id="week" class="form-control" value="{{ $filters['week'] }}">
            </div>

            <div class="col-md-3 period-field" data-period-field="month">
                <label for="month" class="form-label">Mes</label>
                <input type="month" name="month" id="month" class="form-control" value="{{ $filters['month'] }}">
            </div>

            <input type="hidden" name="sort_by" value="{{ $filters['sort_by'] }}">
            <input type="hidden" name="sort_dir" value="{{ $filters['sort_dir'] }}">

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Aplicar filtro</button>
            </div>

            <div class="col-md-3">
                <a href="{{ route('sales.index') }}" class="btn btn-secondary w-100">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="d-none d-md-block table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th><a href="{{ $sortUrl('id') }}" class="text-decoration-none text-reset">ID {{ $sortIcon('id') }}</a></th>
                <th><a href="{{ $sortUrl('sale_date') }}" class="text-decoration-none text-reset">Fecha {{ $sortIcon('sale_date') }}</a></th>
                <th>Cliente</th>
                <th><a href="{{ $sortUrl('total') }}" class="text-decoration-none text-reset">Total {{ $sortIcon('total') }}</a></th>
                <th>Modo</th>
                <th>Estado FEL</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
            <tr>
                <td>{{ $sale->id }}</td>
                <td>{{ optional($sale->sale_date)->format('d/m/Y h:i A') }}</td>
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
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('sales.print', $sale) }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary">Imprimir</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">No hay ventas</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @forelse($sales as $sale)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h5 class="card-title mb-1">Venta #{{ $sale->id }}</h5>
                    <small class="text-muted">{{ optional($sale->sale_date)->format('d/m/Y h:i A') }}</small>
                </div>
                @if($sale->invoice_mode === 'fel')
                    <span class="badge bg-info">FEL</span>
                @else
                    <span class="badge bg-secondary">Local</span>
                @endif
            </div>
            <p class="mb-1"><strong>Cliente:</strong> {{ $sale->customer?->name ?: 'Consumidor Final' }}</p>
            <p class="mb-1"><strong>Total:</strong> Q {{ number_format($sale->total, 2) }}</p>
            <p class="mb-3"><strong>Estado FEL:</strong>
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
            </p>
            <div class="d-grid gap-2">
                <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info">Ver</a>
                <a href="{{ route('sales.print', $sale) }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary">Imprimir</a>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay ventas</div>
    </div>
    @endforelse
</div>

{{ $sales->links() }}

@push('scripts')
<script>
    function togglePeriodFields() {
        const period = document.getElementById('period').value;
        document.querySelectorAll('.period-field').forEach((field) => {
            field.style.display = field.dataset.periodField === period ? '' : 'none';
        });
    }

    document.getElementById('period').addEventListener('change', togglePeriodFields);
    togglePeriodFields();
</script>
@endpush
@endsection
