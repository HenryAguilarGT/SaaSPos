@extends('layouts.marketing')

@section('title', 'Recuperar acceso - SaaS POS')

@section('content')
<section class="marketing-page auth-page">
    <div class="container">
        <div class="auth-showcase">
            <div class="auth-panel auth-panel-dark">
                <span class="marketing-kicker">Continuidad operativa</span>
                <h1>Recuperá tu acceso y seguí vendiendo con normalidad.</h1>
                <p>Te enviamos un enlace para que retomes tu operación comercial de forma segura y rápida.</p>
                <img src="{{ asset('images/marketing/auth-growth.svg') }}" alt="Ilustración de recuperación de cuenta" class="img-fluid auth-illustration">
            </div>
            <div class="auth-panel auth-panel-form">
                <h2>Recuperar contraseña</h2>
                <p class="text-muted mb-4">Ingresá tu correo y te enviaremos un enlace para restablecer tu acceso.</p>

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">Correo</label>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Enviar enlace</button>
                </form>

                <div class="mt-4 text-center">
                    <a href="{{ route('login') }}" class="marketing-link-strong">Volver a iniciar sesión</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
