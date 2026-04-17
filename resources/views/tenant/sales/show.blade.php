@extends('layouts.app')
@section('title', 'Venta #' . $sale->id)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Venta #{{ $sale->id }}</h1>
    <a href="{{ route('sales.print', $sale) }}" target="_blank" rel="noopener" class="btn btn-primary">Reimprimir factura</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Detalles</div>
            <div class="card-body">
                <p><strong>Fecha:</strong> {{ $sale->sale_date }}</p>
                <p><strong>Cliente:</strong> {{ $sale->customer?->name ?: 'Consumidor Final' }}</p>
                <p><strong>NIT:</strong> {{ $sale->customer?->nit ?: 'CF' }}</p>
                <p><strong>Modo:</strong> {{ $sale->invoice_mode === 'fel' ? 'Factura FEL' : 'Venta Local' }}</p>
                <p><strong>Estado:</strong> {{ $sale->status }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Totales</div>
            <div class="card-body">
                <p><strong>Subtotal:</strong> Q {{ number_format($sale->subtotal, 2) }}</p>
                <p><strong>IVA (12%):</strong> Q {{ number_format($sale->tax_amount, 2) }}</p>
                <p><strong>Total:</strong> Q {{ number_format($sale->total, 2) }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Productos</div>
    <div class="card-body">
        <table class="table">
            <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Total</th></tr></thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>Q {{ number_format($item->unit_price, 2) }}</td>
                    <td>Q {{ number_format($item->line_total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($sale->electronicDocuments->count())
<div class="card mb-4">
    <div class="card-header">Documento Electrónico (FEL)</div>
    <div class="card-body">
        @php $doc = $sale->electronicDocuments->first() @endphp
        <p><strong>Estado:</strong> 
            @switch($doc->status)
                @case('certified')<span class="badge bg-success">Certificado</span>@break
                @case('pending')<span class="badge bg-warning">Pendiente</span>@break
                @case('failed')<span class="badge bg-danger">Fallido</span>@break
            @endswitch
        </p>
        @if($doc->uuid)<p><strong>UUID:</strong> <code>{{ $doc->uuid }}</code></p>@endif
        @if($doc->series)<p><strong>Serie:</strong> {{ $doc->series }}</p>@endif
        @if($doc->number)<p><strong>Número:</strong> {{ $doc->number }}</p>@endif
        @if($doc->certified_at)<p><strong>Certificado el:</strong> {{ $doc->certified_at }}</p>@endif
        @if($doc->error_message)
            <div class="text-danger">
                <strong>Error:</strong>
                <div>{!! nl2br(e($doc->error_message)) !!}</div>
            </div>
        @endif
    </div>
</div>
@endif

@if(session('trigger_print'))
<div class="alert alert-info">
    Se envio la venta a impresion automaticamente. Si no salio el ticket, puedes usar el boton <strong>Reimprimir factura</strong>.
</div>

<iframe
    src="{{ route('sales.print', $sale) }}?autoprint=1"
    title="Impresion automatica de ticket"
    style="position:absolute;width:0;height:0;border:0;overflow:hidden"
></iframe>
@endif

<a href="{{ route('sales.index') }}" class="btn btn-secondary">Volver</a>
@endsection
