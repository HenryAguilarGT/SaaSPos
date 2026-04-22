@extends('layouts.app')
@section('title', 'Editar Marca')
@section('content')
<h1>Editar Marca</h1>
<form method="POST" action="{{ route('brands.update', $brand) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nombre de la marca</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $brand->name) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('brands.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
