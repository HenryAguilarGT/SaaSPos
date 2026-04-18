@extends('layouts.app')
@section('title', 'Clientes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Clientes</h1>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">Nuevo Cliente</a>
</div>

<div class="d-none d-md-block">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>NIT</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td>{{ $customer->name }}</td>
                <td><code>{{ $customer->nit ?: 'N/A' }}</code></td>
                <td>{{ $customer->address ?: 'N/A' }}</td>
                <td>
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No hay clientes</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @forelse($customers as $customer)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-3">{{ $customer->name }}</h5>
            <p class="mb-1"><strong>NIT:</strong> {{ $customer->nit ?: 'N/A' }}</p>
            <p class="mb-3"><strong>Dirección:</strong> {{ $customer->address ?: 'N/A' }}</p>
            <div class="d-grid gap-2">
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning">Editar</a>
                <form method="POST" action="{{ route('customers.destroy', $customer) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay clientes</div>
    </div>
    @endforelse
</div>

{{ $customers->links() }}
@endsection
