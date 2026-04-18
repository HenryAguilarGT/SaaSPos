@extends('layouts.marketing')

@section('title', 'Iniciar sesión - SaaS POS')

@section('content')
<section class="marketing-page auth-page">
    <div class="container">
        <div class="auth-showcase">
            <div class="auth-panel auth-panel-dark">
                <span class="marketing-kicker">Acceso comercial</span>
                <h1>Entrá a tu operación y retomá el control del día.</h1>
                <p>Ventas, inventario, proveedores y configuración en una sola plataforma diseñada para negocios que quieren crecer con mejor imagen y más orden.</p>
                <img src="{{ asset('images/marketing/auth-growth.svg') }}" alt="Ilustración corporativa de crecimiento comercial" class="img-fluid auth-illustration">
                <div class="marketing-contact-list">
                    <div><strong>Ideal para:</strong> tiendas, retail, farmacias y negocios en expansión</div>
                    <div><strong>Beneficio:</strong> menos improvisación y más claridad operativa</div>
                </div>
            </div>

            <div class="auth-panel auth-panel-form">
                <h2>Iniciar sesión</h2>
                <p class="text-muted mb-4">Accedé a tu panel y mantené tu negocio avanzando con ritmo profesional.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo</label>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Recuérdame</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="link-secondary">¿Olvidaste tu contraseña?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Ingresar</button>
                </form>

                <div class="mt-4 text-center">
                    <span class="text-muted">¿Aún no tenés cuenta? </span><a href="{{ route('register') }}" class="marketing-link-strong">Solicitá tu acceso</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
