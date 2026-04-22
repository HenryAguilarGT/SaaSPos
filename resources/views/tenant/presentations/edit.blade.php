@extends('layouts.app')
@section('title', 'Editar Presentación')
@section('content')
<h1>Editar Presentación</h1>
<form method="POST" action="{{ route('presentations.update', $presentation) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nombre de la presentación</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $presentation->name) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('presentations.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
