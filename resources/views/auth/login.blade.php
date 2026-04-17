@extends('layouts.app')

@section('title', 'Iniciar sesión - SaaS POS')

@section('content')
<section class="auth-landing d-flex align-items-center justify-content-center min-vh-100 text-white">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="hero-copy p-4 p-md-5 rounded-4 bg-dark bg-opacity-50 shadow-lg">
                    <span class="badge bg-warning text-dark mb-3">SaaS POS</span>
                    <h1 class="display-5 fw-bold">Tu tienda digital con estilo</h1>
                    <p class="lead mb-4">Diseñado para que cada venta se vea más profesional, más rápido y más atractivo. Convierte tu negocio en una experiencia impecable.</p>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <span class="fs-4 text-warning">•</span>
                            <div>
                                <strong>Interfaz moderna</strong>
                                <p class="mb-0 text-muted">Menu, ventas, clientes y facturación en un solo lugar.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="fs-4 text-warning">•</span>
                            <div>
                                <strong>Listo para FEL</strong>
                                <p class="mb-0 text-muted">Prepárate para facturación electrónica en Guatemala.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="fs-4 text-warning">•</span>
                            <div>
                                <strong>Rápido y confiable</strong>
                                <p class="mb-0 text-muted">Una experiencia de navegación fluida para impulsar tus ventas.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-lg border-0 overflow-hidden">
                    <div class="card-body p-5">
                        <h2 class="fw-bold mb-3">Inicia sesión</h2>
                        <p class="text-muted mb-4">Accede a tu panel y comienza a vender con estilo.</p>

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

                            <button type="submit" class="btn btn-warning btn-lg w-100">Ingresar</button>
                        </form>

                        <div class="mt-4 text-center">
                            <span class="text-muted">¿Nuevo? </span><a href="{{ route('register') }}" class="fw-bold text-warning">Crea tu cuenta</a>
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
                radial-gradient(circle at bottom right, rgba(13, 110, 253, 0.25), transparent 18%),
                linear-gradient(120deg, #0d6efd 0%, #6610f2 100%);
}
.auth-landing .hero-copy {
    backdrop-filter: blur(12px);
}
</style>
@endpush
@endsection
