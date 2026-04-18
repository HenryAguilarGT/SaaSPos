@extends('layouts.marketing')

@section('title', 'Restablecer contraseña - SaaS POS')

@section('content')
<section class="marketing-page auth-page">
    <div class="container">
        <div class="auth-showcase">
            <div class="auth-panel auth-panel-dark">
                <span class="marketing-kicker">Recuperar acceso</span>
                <h1>Volvé a entrar y seguí operando sin fricción.</h1>
                <p>Restablecé tu contraseña para retomar ventas, inventario y administración desde una sola plataforma.</p>
                <img src="{{ asset('images/marketing/auth-growth.svg') }}" alt="Ilustración de recuperación de acceso" class="img-fluid auth-illustration">
            </div>
            <div class="auth-panel auth-panel-form">
                <h2>Restablecer contraseña</h2>
                <p class="text-muted mb-4">Definí una nueva contraseña para seguir usando tu panel comercial.</p>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo</label>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Nueva contraseña</label>
                        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password-confirm" class="form-label">Confirmar contraseña</label>
                        <input id="password-confirm" type="password" class="form-control form-control-lg" name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Guardar nueva contraseña</button>
                </form>
                <div class="mt-4 text-center">
                    <a href="{{ route('login') }}" class="marketing-link-strong">Volver al inicio de sesión</a>
                </div>
            </div>
        </div>
    </div>    
</section>
@endsection
