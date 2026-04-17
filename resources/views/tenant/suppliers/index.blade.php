@extends('layouts.app')
@section('title', 'Proveedores')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Proveedores</h1>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">Nuevo Proveedor</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Proveedor</th>
            <th>Contacto</th>
            <th>Teléfono</th>
            <th>NIT</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($suppliers as $supplier)
        <tr>
            <td>{{ $supplier->name }}</td>
            <td>{{ $supplier->contact_name ?: 'N/A' }}</td>
            <td>{{ $supplier->phone ?: 'N/A' }}</td>
            <td><code>{{ $supplier->nit ?: 'N/A' }}</code></td>
            <td>{{ $supplier->address ?: 'N/A' }}</td>
            <td>
                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">Editar</a>
                <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar proveedor?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">No hay proveedores registrados</td></tr>
        @endforelse
    </tbody>
</table>

{{ $suppliers->links() }}
@endsection
