@extends('layouts.marketing')

@section('title', 'Confirmar contraseña - SaaS POS')

@section('content')
<section class="marketing-page auth-page">
    <div class="container">
        <div class="auth-showcase">
            <div class="auth-panel auth-panel-dark">
                <span class="marketing-kicker">Seguridad comercial</span>
                <h1>Confirmá tu identidad para continuar.</h1>
                <p>Protegemos las acciones sensibles dentro de una operación donde inventario, precios y ventas importan de verdad.</p>
                <img src="{{ asset('images/marketing/auth-growth.svg') }}" alt="Ilustración de seguridad comercial" class="img-fluid auth-illustration">
            </div>
            <div class="auth-panel auth-panel-form">
                <h2>Confirmar contraseña</h2>
                <p class="text-muted mb-4">Ingresá tu contraseña actual para continuar con esta acción.</p>

                <form method="POST" action="{{ route('password.confirm') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Confirmar</button>
                </form>

                @if (Route::has('password.request'))
                    <div class="mt-4 text-center">
                        <a href="{{ route('password.request') }}" class="marketing-link-strong">¿Olvidaste tu contraseña?</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
