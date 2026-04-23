@extends('layouts.app')
@section('title', 'Editar Usuario')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Editar Usuario</h1>
        <p class="text-muted mb-0">Tenant: {{ $tenant->name }}</p>
    </div>
    <a href="{{ route('owner.tenants.show', $tenant) }}" class="btn btn-secondary">Volver al Tenant</a>
</div>

<form method="POST" action="{{ route('owner.tenants.users.update', [$tenant, $user->id]) }}">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Rol</label>
            <select name="role" class="form-select" required>
                <option value="tenant_admin" {{ old('role', $user->role) === 'tenant_admin' ? 'selected' : '' }}>Administrador del tenant</option>
                <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staff</option>
            </select>
        </div>
        <div class="col-md-6 mb-3 d-flex align-items-end">
            <div class="alert alert-info w-100 mb-0">
                Si dejas la contraseña vacía, el usuario conservará la actual.
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nueva contraseña</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Confirmar nueva contraseña</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Guardar cambios</button>
    <a href="{{ route('owner.tenants.show', $tenant) }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
