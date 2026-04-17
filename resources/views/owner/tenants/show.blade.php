@extends('layouts.app')
@section('title', $tenant->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $tenant->name }}</h1>
    <div>
        <a href="{{ route('owner.tenants.edit', $tenant) }}" class="btn btn-secondary">Editar</a>
        <a href="{{ route('owner.tenants.support-login', $tenant) }}" class="btn btn-info">Entrar como soporte</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Información Fiscal</div>
            <div class="card-body">
                <p><strong>NIT:</strong> {{ $tenant->nit }}</p>
                <p><strong>Teléfono:</strong> {{ $tenant->phone }}</p>
                <p><strong>Razón Social:</strong> {{ $tenant->legal_name }}</p>
                <p><strong>Nombre Comercial:</strong> {{ $tenant->trade_name }}</p>
                <p><strong>Dirección:</strong> {{ $tenant->address }}</p>
                <p><strong>Código Establecimiento:</strong> {{ $tenant->establishment_code }}</p>
                <p><strong>Estado:</strong> 
                    @switch($tenant->status)
                        @case('pending')<span class="badge bg-warning">Pendiente</span>@break
                        @case('approved')<span class="badge bg-success">Aprobado</span>@break
                        @case('suspended')<span class="badge bg-danger">Suspendido</span>@break
                    @endswitch
                </p>
                @if($tenant->approved_at)
                    <p><strong>Aprobado el:</strong> {{ $tenant->approved_at }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Estadísticas</div>
            <div class="card-body">
                <p><strong>Usuarios:</strong> {{ $tenant->users->count() }}</p>
                <p><strong>Productos:</strong> {{ $tenant->products->count() }}</p>
                <p><strong>Clientes:</strong> {{ $tenant->customers->count() }}</p>
                <p><strong>Ventas:</strong> {{ $tenant->sales->count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Configuración FEL</div>
    <div class="card-body">
        @if($tenant->felConfig->count())
            <table class="table table-sm">
                <tr><th>Proveedor</th><th>Ambiente</th><th>Activo</th></tr>
                @foreach($tenant->felConfig as $config)
                <tr>
                    <td>{{ $config->provider }}</td>
                    <td>{{ $config->environment }}</td>
                    <td>{{ $config->is_active ? 'Sí' : 'No' }}</td>
                </tr>
                @endforeach
            </table>
        @else
            <p class="text-muted">Sin configuración FEL</p>
        @endif
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Usuarios</span>
        <a href="{{ route('owner.tenants.users.create', $tenant) }}" class="btn btn-sm btn-primary">Agregar Usuario</a>
    </div>
    <div class="card-body">
        @if($tenant->users->count())
            <table class="table table-sm">
                <tr><th>Nombre</th><th>Email</th><th>Rol</th></tr>
                @foreach($tenant->users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                </tr>
                @endforeach
            </table>
        @else
            <p class="text-muted">Sin usuarios</p>
        @endif
    </div>
</div>
@endsection
