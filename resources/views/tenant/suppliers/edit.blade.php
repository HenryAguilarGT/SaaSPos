@extends('layouts.app')
@section('title', 'Editar Proveedor')
@section('content')
<h1>Editar Proveedor</h1>
<form method="POST" action="{{ route('suppliers.update', $supplier) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nombre de proveedor</label>
        <input type="text" name="name" class="form-control" value="{{ $supplier->name }}" required>
    </div>
    <div class="mb-3">
        <label>Nombre del contacto</label>
        <input type="text" name="contact_name" class="form-control" value="{{ $supplier->contact_name }}">
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Teléfono</label>
            <input type="text" name="phone" class="form-control" value="{{ $supplier->phone }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>NIT</label>
            <input type="text" name="nit" class="form-control" value="{{ $supplier->nit }}">
        </div>
    </div>
    <div class="mb-3">
        <label>Dirección</label>
        <textarea name="address" class="form-control" rows="3">{{ $supplier->address }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
