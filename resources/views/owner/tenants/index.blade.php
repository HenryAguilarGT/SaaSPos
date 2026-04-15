@extends('layouts.app')
@section('title', 'Tenants')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Tenants</h1>
    <a href="{{ route('owner.tenants.create') }}" class="btn btn-primary">Nuevo Tenant</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Slug</th>
            <th>NIT</th>
            <th>Estado</th>
            <th>Usuarios</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tenants as $tenant)
        <tr>
            <td>{{ $tenant->name }}</td>
            <td><code>{{ $tenant->slug }}</code></td>
            <td>{{ $tenant->nit }}</td>
            <td>
                @switch($tenant->status)
                    @case('pending')
                        <span class="badge bg-warning">Pendiente</span>
                        @break
                    @case('approved')
                        <span class="badge bg-success">Aprobado</span>
                        @break
                    @case('suspended')
                        <span class="badge bg-danger">Suspendido</span>
                        @break
                @endswitch
            </td>
            <td>{{ $tenant->users->count() }}</td>
            <td>
                <a href="{{ route('owner.tenants.show', $tenant) }}" class="btn btn-sm btn-info">Ver</a>
                @if($tenant->status === 'pending')
                    <form method="POST" action="{{ route('owner.tenants.approve', $tenant) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">Aprobar</button>
                    </form>
                @endif
                @if($tenant->status === 'approved')
                    <form method="POST" action="{{ route('owner.tenants.suspend', $tenant) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-warning">Suspender</button>
                    </form>
                @endif
                @if($tenant->status === 'suspended')
                    <form method="POST" action="{{ route('owner.tenants.activate', $tenant) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">Activar</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $tenants->links() }}
@endsection