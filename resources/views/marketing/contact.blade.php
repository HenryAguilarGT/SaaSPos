@extends('layouts.marketing')

@section('title', 'Contáctenos - SaaS POS Guatemala')

@section('content')
<section class="marketing-page">
    <div class="container">
        <div class="marketing-hero marketing-hero-page">
            <div class="marketing-copy">
                <span class="marketing-kicker">Contáctenos</span>
                <h1>Hablemos de cómo modernizar tu operación comercial.</h1>
                <p>Si querés una demo, una propuesta o validar si SaaS POS encaja en tu tipo de negocio, este es el mejor punto de partida.</p>
                <div class="marketing-contact-list">
                    <div><strong>Correo:</strong> admin@saaspos.gt</div>
                    <div><strong>Horario:</strong> Lunes a viernes, 8:00 AM a 6:00 PM</div>
                    <div><strong>Atención:</strong> Comercios, retail, farmacias y negocios en crecimiento</div>
                </div>
            </div>
            <div class="marketing-cta-card">
                <h3>Solicitá una demo</h3>
                <p>Mostranos tu operación y te proponemos el mejor punto de partida.</p>
                <a href="mailto:admin@saaspos.gt?subject=Demo%20SaaS%20POS" class="btn btn-primary w-100 mb-2">Escribir por correo</a>
                <a href="{{ route('register') }}" class="btn btn-secondary w-100">Crear cuenta de prueba</a>
            </div>
        </div>
    </div>
</section>
@endsection
