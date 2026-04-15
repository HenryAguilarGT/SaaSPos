@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1>Dashboard</h1>
<p>Bienvenido, {{ Auth::user()->name }}</p>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Productos</h5>
                <p class="card-text display-4">{{ Auth::user()->tenant?->products->count() ?? 0 }}</p>
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-primary">Ver</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Clientes</h5>
                <p class="card-text display-4">{{ Auth::user()->tenant?->customers->count() ?? 0 }}</p>
                <a href="{{ route('customers.index') }}" class="btn btn-sm btn-primary">Ver</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Ventas</h5>
                <p class="card-text display-4">{{ Auth::user()->tenant?->sales->count() ?? 0 }}</p>
                <a href="{{ route('sales.index') }}" class="btn btn-sm btn-primary">Ver</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Config FEL</h5>
                <p class="card-text">{{ Auth::user()->tenant?->felConfig->count() ?? 0 }} configuraciones</p>
                <a href="{{ route('fel-configs.index') }}" class="btn btn-sm btn-primary">Ver</a>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('sales.create') }}" class="btn btn-success btn-lg">Nueva Venta</a>
</div>
@endsection