@extends('layouts.app')
@section('title', 'Editar Tenant')
@section('content')
<h1>Editar Tenant</h1>
<form method="POST" action="{{ route('owner.tenants.update', $tenant) }}">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $tenant->name) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>NIT</label>
            <input type="text" name="nit" class="form-control" value="{{ old('nit', $tenant->nit) }}">
        </div>
    </div>
    <div class="mb-3">
        <label>Teléfono</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $tenant->phone) }}">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Razón Social</label>
            <input type="text" name="legal_name" class="form-control" value="{{ old('legal_name', $tenant->legal_name) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Nombre Comercial</label>
            <input type="text" name="trade_name" class="form-control" value="{{ old('trade_name', $tenant->trade_name) }}">
        </div>
    </div>
    <div class="mb-3">
        <label>Dirección</label>
        <textarea name="address" class="form-control">{{ old('address', $tenant->address) }}</textarea>
    </div>
    <div class="mb-3">
        <label>Código de Establecimiento</label>
        <input type="text" name="establishment_code" class="form-control" value="{{ old('establishment_code', $tenant->establishment_code) }}">
    </div>
    <button type="submit" class="btn btn-primary">Guardar cambios</button>
    <a href="{{ route('owner.tenants.show', $tenant) }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
