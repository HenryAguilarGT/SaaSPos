@extends('layouts.app')
@section('title', 'Nueva Configuración FEL')
@section('content')
<h1>Nueva Configuración FEL</h1>
<form method="POST" action="{{ route('fel-configs.store') }}">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Cliente</label>
            <input type="text" name="cliente" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Usuario</label>
            <input type="text" name="usuario" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label>Clave</label>
        <input type="password" name="clave" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Base URL</label>
        <input type="url" name="base_url" class="form-control" value="http://pruebas.ecofactura.com.gt:8080" required>
    </div>
    <div class="mb-3">
        <label>Ambiente</label>
        <select name="environment" class="form-select">
            <option value="test">Pruebas</option>
            <option value="production">Producción</option>
        </select>
    </div>
    <div class="mb-3">
        <label>
            <input type="checkbox" name="is_active" value="1" checked> Activa
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('fel-configs.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection