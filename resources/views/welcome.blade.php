@extends('layouts.marketing')

@section('title', 'SaaS POS Guatemala')

@section('content')
<section class="marketing-page">
    <div class="container">
        <div class="marketing-hero">
            <div class="marketing-copy">
                <span class="marketing-kicker">POS, inventario y operación comercial</span>
                <h1>Vendé con una plataforma que se siente seria desde la primera impresión.</h1>
                <p>SaaS POS Guatemala combina ventas, productos, proveedores, recompras y preparación para FEL en una experiencia limpia, comercial y lista para ayudarte a crecer.</p>
                <div class="marketing-cta-row">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Solicitar demo</a>
                    <a href="{{ route('marketing.pricing') }}" class="btn btn-secondary btn-lg">Ver precios</a>
                </div>
                <div class="marketing-stat-row">
                    <div><strong>Más orden</strong><span>Productos, stock y costos bajo control</span></div>
                    <div><strong>Más presencia</strong><span>Una experiencia moderna para tu equipo</span></div>
                    <div><strong>Más preparación</strong><span>Base correcta para crecer con FEL</span></div>
                </div>
            </div>
            <div class="marketing-visual-card marketing-visual-large">
                <img src="{{ asset('images/marketing/hero-dashboard.svg') }}" alt="Vista promocional del panel de SaaS POS" class="img-fluid">
            </div>
        </div>

        <div class="marketing-grid-three mt-5">
            <article class="marketing-info-card">
                <h3>Ventas más claras</h3>
                <p>Procesos simples para cobrar, consultar clientes y mantener una operación comercial más fluida.</p>
            </article>
            <article class="marketing-info-card">
                <h3>Inventario con criterio</h3>
                <p>Productos, proveedores y recompras en una lógica más ordenada para tomar mejores decisiones.</p>
            </article>
            <article class="marketing-info-card">
                <h3>Imagen corporativa</h3>
                <p>Una plataforma visualmente sobria y confiable para transmitir profesionalismo a tu negocio.</p>
            </article>
        </div>
    </div>
</section>
@endsection
