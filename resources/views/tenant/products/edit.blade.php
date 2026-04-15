@extends('layouts.app')
@section('title', 'Editar Producto')
@section('content')
<h1>Editar Producto</h1>
<form method="POST" action="{{ route('products.update', $product) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
    </div>
    <div class="mb-3">
        <label>SKU</label>
        <input type="text" name="sku" class="form-control" value="{{ $product->sku }}">
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" name="price" step="0.01" class="form-control" value="{{ $product->price }}" required>
    </div>
    <div class="mb-3">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}> Activo
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection