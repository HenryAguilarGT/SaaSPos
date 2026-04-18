@extends('layouts.marketing')

@section('title', 'Crear cuenta - SaaS POS')

@section('content')
<section class="marketing-page auth-page">
    <div class="container">
        <div class="auth-showcase auth-showcase-reverse">
            <div class="auth-panel auth-panel-dark">
                <span class="marketing-kicker">Empezá con una mejor imagen</span>
                <h1>Creá tu cuenta y convertí tu operación en algo más profesional.</h1>
                <p>Ideal para negocios que necesitan vender con orden, presentar mejor su operación y preparar su crecimiento comercial.</p>
                <img src="{{ asset('images/marketing/auth-growth.svg') }}" alt="Ilustración promocional de expansión comercial" class="img-fluid auth-illustration">
                <div class="marketing-contact-list">
                    <div><strong>Incluye:</strong> ventas, productos, proveedores y control comercial</div>
                    <div><strong>Enfoque:</strong> simplicidad, presentación y escalabilidad</div>
                </div>
            </div>

            <div class="auth-panel auth-panel-form">
                <h2>Crear cuenta</h2>
                <p class="text-muted mb-4">Abrí tu espacio y empezá a operar con una plataforma más presentable y mejor estructurada.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo</label>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password-confirm" class="form-label">Confirmar contraseña</label>
                        <input id="password-confirm" type="password" class="form-control form-control-lg" name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Crear cuenta</button>
                </form>

                <div class="mt-4 text-center">
                    <span class="text-muted">¿Ya tenés cuenta? </span><a href="{{ route('login') }}" class="marketing-link-strong">Iniciá sesión</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
