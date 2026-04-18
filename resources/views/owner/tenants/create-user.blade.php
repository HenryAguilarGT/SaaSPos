@extends('layouts.app')
@section('title', 'Nuevo Usuario')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Nuevo Usuario</h1>
        <p class="text-muted mb-0">Tenant: {{ $tenant->name }}</p>
    </div>
    <a href="{{ route('owner.tenants.users', $tenant) }}" class="btn btn-secondary">Volver a Usuarios</a>
</div>

<form method="POST" action="{{ route('owner.tenants.users.store', $tenant) }}">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Rol</label>
            <select name="role" class="form-select" required>
                <option value="">Seleccione un rol</option>
                <option value="tenant_admin" {{ old('role') === 'tenant_admin' ? 'selected' : '' }}>Administrador del tenant</option>
                <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
            </select>
        </div>
        <div class="col-md-6 mb-3 d-flex align-items-end">
            <div class="alert alert-info w-100 mb-0">
                El usuario quedará asociado automáticamente a este tenant.
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Crear Usuario</button>
    <a href="{{ route('owner.tenants.users', $tenant) }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
