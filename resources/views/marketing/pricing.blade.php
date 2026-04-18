@extends('layouts.marketing')

@section('title', 'Precios - SaaS POS Guatemala')

@section('content')
<section class="marketing-page">
    <div class="container">
        <div class="marketing-hero marketing-hero-page">
            <div class="marketing-copy">
                <span class="marketing-kicker">Precios</span>
                <h1>Planes pensados para negocios que quieren crecer con orden.</h1>
                <p>Podés comenzar con una operación ligera o escalar a una implementación más completa. El objetivo es vender mejor, no complicarte más.</p>
            </div>
            <div class="marketing-visual-card">
                <img src="{{ asset('images/marketing/pricing-stack.svg') }}" alt="Ilustración de planes SaaS POS" class="img-fluid">
            </div>
        </div>

        <div class="pricing-grid">
            <article class="pricing-card">
                <span class="pricing-label">Inicio</span>
                <h3>Q149/mes</h3>
                <p>Para operaciones pequeñas que quieren un POS serio y fácil de usar.</p>
                <ul>
                    <li>Ventas y clientes</li>
                    <li>Catálogo de productos</li>
                    <li>Panel administrativo</li>
                </ul>
            </article>
            <article class="pricing-card pricing-card-featured">
                <span class="pricing-label">Recomendado</span>
                <h3>Q299/mes</h3>
                <p>El plan ideal para comercios que manejan inventario, proveedores y necesitan crecer con procesos.</p>
                <ul>
                    <li>Inventario y recompras</li>
                    <li>Proveedores y costos</li>
                    <li>Configuración comercial más completa</li>
                </ul>
            </article>
            <article class="pricing-card">
                <span class="pricing-label">Empresa</span>
                <h3>A medida</h3>
                <p>Para implementaciones con más usuarios, acompañamiento y necesidades especiales de operación.</p>
                <ul>
                    <li>Onboarding guiado</li>
                    <li>Ajustes de despliegue</li>
                    <li>Soporte prioritario</li>
                </ul>
            </article>
        </div>
    </div>
</section>
@endsection
