@extends('layouts.marketing')

@section('title', 'Acerca de SaaS POS Guatemala')

@section('content')
<section class="marketing-page">
    <div class="container">
        <div class="marketing-hero marketing-hero-page">
            <div class="marketing-copy">
                <span class="marketing-kicker">Acerca de SaaS POS</span>
                <h1>Un POS creado para vender mejor y transmitir más confianza.</h1>
                <p>SaaS POS Guatemala nace para darle a comercios, tiendas, farmacias, abarroterías y negocios en crecimiento una plataforma clara, moderna y lista para operar con orden.</p>
            </div>
            <div class="marketing-visual-card">
                <img src="{{ asset('images/marketing/hero-dashboard.svg') }}" alt="Vista ilustrada del panel SaaS POS" class="img-fluid">
            </div>
        </div>

        <div class="marketing-grid-three mt-5">
            <article class="marketing-info-card">
                <h3>Más control</h3>
                <p>Productos, existencias, proveedores, recompras y ventas centralizados en una experiencia que reduce improvisación.</p>
            </article>
            <article class="marketing-info-card">
                <h3>Más presencia</h3>
                <p>Diseño limpio y corporativo para que tu equipo trabaje con una herramienta que se siente profesional desde el primer clic.</p>
            </article>
            <article class="marketing-info-card">
                <h3>Más preparación</h3>
                <p>La base correcta para crecer con procesos, facturación FEL y operación comercial más consistente.</p>
            </article>
        </div>
    </div>
</section>
@endsection
