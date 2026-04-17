@extends('layouts.app')

@section('title', 'Crear cuenta - SaaS POS')

@section('content')
<section class="auth-landing d-flex align-items-center justify-content-center min-vh-100 text-white">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 order-lg-2">
                <div class="hero-copy p-4 p-md-5 rounded-4 bg-dark bg-opacity-50 shadow-lg">
                    <span class="badge bg-warning text-dark mb-3">Regístrate hoy</span>
                    <h1 class="display-5 fw-bold">Crea tu cuenta y lidera ventas</h1>
                    <p class="lead mb-4">Un sistema con presencia y ritmo para que tu negocio luzca moderno y profesional desde el inicio.</p>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <span class="fs-4 text-warning">★</span>
                            <div>
                                <strong>Fácil de usar</strong>
                                <p class="mb-0 text-muted">Registra tu tienda en segundos y comienza a vender.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="fs-4 text-warning">★</span>
                            <div>
                                <strong>Estilo profesional</strong>
                                <p class="mb-0 text-muted">Un diseño que refleja crecimiento y confianza.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="fs-4 text-warning">★</span>
                            <div>
                                <strong>Preparado para FEL</strong>
                                <p class="mb-0 text-muted">Todo listo para facturación electrónica en Guatemala.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 order-lg-1">
                <div class="card shadow-lg border-0 overflow-hidden">
                    <div class="card-body p-5">
                        <h2 class="fw-bold mb-3">Crear cuenta</h2>
                        <p class="text-muted mb-4">Comienza a administrar tu tienda con una interfaz moderna y potente.</p>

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

                            <button type="submit" class="btn btn-warning btn-lg w-100">Crear cuenta</button>
                        </form>

                        <div class="mt-4 text-center">
                            <span class="text-muted">¿Ya tienes cuenta? </span><a href="{{ route('login') }}" class="fw-bold text-warning">Inicia sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<style>
.auth-landing {
    background: radial-gradient(circle at top left, rgba(255, 193, 7, 0.25), transparent 25%),
                radial-gradient(circle at bottom right, rgba(220, 53, 69, 0.2), transparent 18%),
                linear-gradient(120deg, #6610f2 0%, #0d6efd 100%);
}
.auth-landing .hero-copy {
    backdrop-filter: blur(12px);
}
</style>
@endpush
@endsection
