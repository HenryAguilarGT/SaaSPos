@extends('layouts.app')
@section('title', 'Nuevo Proveedor')
@section('content')
<h1>Nuevo Proveedor</h1>
<form method="POST" action="{{ route('suppliers.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nombre de proveedor</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Nombre del contacto</label>
        <input type="text" name="contact_name" class="form-control">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Teléfono</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label>NIT</label>
            <input type="text" name="nit" class="form-control">
        </div>
    </div>
    <div class="mb-3">
        <label>Dirección</label>
        <textarea name="address" class="form-control" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Crear</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
