@extends('layouts.app')
@section('title', 'Nueva Presentación')
@section('content')
<h1>Nueva Presentación</h1>
<form method="POST" action="{{ route('presentations.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nombre de la presentación</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Ejemplo: Litro" required>
    </div>
    <button type="submit" class="btn btn-primary">Crear</button>
    <a href="{{ route('presentations.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
