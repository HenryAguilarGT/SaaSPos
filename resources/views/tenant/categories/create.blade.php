@extends('layouts.app')
@section('title', 'Nueva Categoría')
@section('content')
<h1>Nueva Categoría</h1>
<form method="POST" action="{{ route('categories.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nombre de la categoría</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Ejemplo: Lácteos" required>
    </div>
    <button type="submit" class="btn btn-primary">Crear</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
