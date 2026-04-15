@extends('layouts.app')
@section('title', 'Editar Cliente')
@section('content')
<h1>Editar Cliente</h1>
<form method="POST" action="{{ route('customers.update', $customer) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" value="{{ $customer->name }}" required>
    </div>
    <div class="mb-3">
        <label>NIT</label>
        <input type="text" name="nit" class="form-control" value="{{ $customer->nit }}">
    </div>
    <div class="mb-3">
        <label>Dirección</label>
        <textarea name="address" class="form-control">{{ $customer->address }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection