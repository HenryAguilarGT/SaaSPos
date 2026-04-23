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
                <th>Estado</th>
                <th>Creado</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    @if($user->trashed())
                        <span class="badge bg-secondary">Inactivo</span>
                    @else
                        <span class="badge bg-success">Activo</span>
                    @endif
                </td>
                <td>{{ $user->created_at?->format('d/m/Y H:i') }}</td>
                <td class="text-end">
                    <div class="d-inline-flex gap-2 flex-wrap justify-content-end">
                        <a href="{{ route('owner.tenants.users.edit', [$tenant, $user->id]) }}" class="btn btn-sm btn-warning">Editar</a>
                        @if($user->trashed())
                            <form method="POST" action="{{ route('owner.tenants.users.restore', [$tenant, $user->id]) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Reactivar</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('owner.tenants.users.deactivate', [$tenant, $user->id]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Desactivar este usuario?')">Desactivar</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No hay usuarios registrados</td></tr>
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
            <p class="mb-1"><strong>Estado:</strong> {{ $user->trashed() ? 'Inactivo' : 'Activo' }}</p>
            <p class="mb-3"><strong>Creado:</strong> {{ $user->created_at?->format('d/m/Y H:i') }}</p>
            <div class="d-grid gap-2">
                <a href="{{ route('owner.tenants.users.edit', [$tenant, $user->id]) }}" class="btn btn-sm btn-warning">Editar</a>
                @if($user->trashed())
                    <form method="POST" action="{{ route('owner.tenants.users.restore', [$tenant, $user->id]) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success w-100">Reactivar</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('owner.tenants.users.deactivate', [$tenant, $user->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('¿Desactivar este usuario?')">Desactivar</button>
                    </form>
                @endif
            </div>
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
