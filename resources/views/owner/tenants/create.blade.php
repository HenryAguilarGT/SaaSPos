@extends('layouts.app')
@section('title', 'Nuevo Tenant')
@section('content')
<h1>Nuevo Tenant</h1>
<form method="POST" action="{{ route('owner.tenants.store') }}">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Nombre</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>NIT</label>
            <input type="text" name="nit" class="form-control">
        </div>
    </div>
    <div class="mb-3">
        <label>Teléfono</label>
        <input type="text" name="phone" class="form-control">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Razón Social</label>
            <input type="text" name="legal_name" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label>Nombre Comercial</label>
            <input type="text" name="trade_name" class="form-control">
        </div>
    </div>
    <div class="mb-3">
        <label>Dirección</label>
        <textarea name="address" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Código de Establecimiento</label>
        <input type="text" name="establishment_code" class="form-control" value="1">
    </div>
    <button type="submit" class="btn btn-primary">Crear Tenant</button>
    <a href="{{ route('owner.tenants.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
