@extends('layouts.app')
@section('title', 'Configuración de Empresa')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Configuración de Empresa</h1>
        <p class="text-muted mb-0">Estos datos se usarán luego para la impresión de facturas y documentos de venta.</p>
    </div>
</div>

@if(! Auth::user()->isTenantAdmin())
    <div class="alert alert-info">
        Puedes consultar la información de la empresa, pero solo el administrador del tenant puede modificarla.
    </div>
@endif

<form method="POST" action="{{ route('company-settings.update') }}">
    @csrf
    @method('PUT')

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nombre de la empresa</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $tenant->name) }}"
                        required
                        {{ Auth::user()->isTenantAdmin() ? '' : 'disabled' }}
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="trade_name" class="form-label">Nombre comercial</label>
                    <input
                        type="text"
                        id="trade_name"
                        name="trade_name"
                        class="form-control @error('trade_name') is-invalid @enderror"
                        value="{{ old('trade_name', $tenant->trade_name) }}"
                        {{ Auth::user()->isTenantAdmin() ? '' : 'disabled' }}
                    >
                    @error('trade_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="legal_name" class="form-label">Razón social</label>
                    <input
                        type="text"
                        id="legal_name"
                        name="legal_name"
                        class="form-control @error('legal_name') is-invalid @enderror"
                        value="{{ old('legal_name', $tenant->legal_name) }}"
                        {{ Auth::user()->isTenantAdmin() ? '' : 'disabled' }}
                    >
                    @error('legal_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label for="nit" class="form-label">NIT</label>
                    <input
                        type="text"
                        id="nit"
                        name="nit"
                        class="form-control @error('nit') is-invalid @enderror"
                        value="{{ old('nit', $tenant->nit) }}"
                        {{ Auth::user()->isTenantAdmin() ? '' : 'disabled' }}
                    >
                    @error('nit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label for="phone" class="form-label">Teléfono</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $tenant->phone) }}"
                        placeholder="Ej. 5555-5555"
                        {{ Auth::user()->isTenantAdmin() ? '' : 'disabled' }}
                    >
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="address" class="form-label">Dirección</label>
                    <textarea
                        id="address"
                        name="address"
                        class="form-control @error('address') is-invalid @enderror"
                        rows="3"
                        {{ Auth::user()->isTenantAdmin() ? '' : 'disabled' }}
                    >{{ old('address', $tenant->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="establishment_code" class="form-label">Código de establecimiento</label>
                    <input
                        type="text"
                        id="establishment_code"
                        name="establishment_code"
                        class="form-control @error('establishment_code') is-invalid @enderror"
                        value="{{ old('establishment_code', $tenant->establishment_code) }}"
                        {{ Auth::user()->isTenantAdmin() ? '' : 'disabled' }}
                    >
                    <small class="form-text text-muted">Útil para FEL y documentos fiscales.</small>
                    @error('establishment_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        @if(Auth::user()->isTenantAdmin())
            <div class="card-footer bg-white">
                <button type="submit" class="btn btn-primary">Guardar configuración</button>
            </div>
        @endif
    </div>
</form>
@endsection
