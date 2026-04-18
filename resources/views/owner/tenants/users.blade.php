@extends('layouts.app')
@section('title', 'Usuarios del Tenant')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Usuarios</h1>
        <p class="text-muted mb-0">Tenant: {{ $tenant->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('owner.tenants.show', $tenant) }}" class="btn btn-secondary">Volver al Tenant</a>
        <a href="{{ route('owner.tenants.users.create', $tenant) }}" class="btn btn-primary">Agregar Usuario</a>
    </div>
</div>

<div class="d-none d-md-block">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Creado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>{{ $user->created_at?->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No hay usuarios registrados</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-none">
    @forelse($users as $user)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title mb-2">{{ $user->name }}</h5>
            <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
            <p class="mb-1"><strong>Rol:</strong> {{ $user->role }}</p>
            <p class="mb-0"><strong>Creado:</strong> {{ $user->created_at?->format('d/m/Y H:i') }}</p>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center">No hay usuarios registrados</div>
    </div>
    @endforelse
</div>

{{ $users->links() }}
@endsection
