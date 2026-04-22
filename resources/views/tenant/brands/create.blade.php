@extends('layouts.app')
@section('title', 'Nueva Marca')
@section('content')
<h1>Nueva Marca</h1>
<form method="POST" action="{{ route('brands.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nombre de la marca</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Ejemplo: Lala" required>
    </div>
    <button type="submit" class="btn btn-primary">Crear</button>
    <a href="{{ route('brands.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
