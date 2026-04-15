@extends('layouts.app')
@section('title', 'Nuevo Cliente')
@section('content')
<h1>Nuevo Cliente</h1>
<form method="POST" action="{{ route('customers.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>NIT</label>
        <input type="text" name="nit" class="form-control">
    </div>
    <div class="mb-3">
        <label>Dirección</label>
        <textarea name="address" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Crear</button>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection