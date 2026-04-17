@extends('layouts.app')
@section('title', 'Editar Configuración FEL')
@section('content')
<h1>Editar Configuración FEL</h1>
<form method="POST" action="{{ route('fel-configs.update', $felConfig) }}">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Cliente</label>
            <input type="text" name="cliente" class="form-control" value="{{ $felConfig->cliente }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Usuario</label>
            <input type="text" name="usuario" class="form-control" value="{{ $felConfig->usuario }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label>Clave</label>
        <input type="password" name="clave" class="form-control" value="{{ $felConfig->clave }}" required>
    </div>
    <div class="mb-3">
        <label>Base URL</label>
        <input type="url" name="base_url" class="form-control" value="{{ $felConfig->base_url }}" required>
        <small class="form-text text-muted">Ingrese la URL base del servicio, sin añadir /fel. Ejemplo: http://pruebas.ecofactura.com.gt:8080</small>
    </div>
    <div class="mb-3">
        <label>Ambiente</label>
        <select name="environment" class="form-select">
            <option value="test" {{ $felConfig->environment === 'test' ? 'selected' : '' }}>Pruebas</option>
            <option value="production" {{ $felConfig->environment === 'production' ? 'selected' : '' }}>Producción</option>
        </select>
    </div>
    <div class="mb-3">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ $felConfig->is_active ? 'checked' : '' }}> Activa
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
    <a href="{{ route('fel-configs.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection