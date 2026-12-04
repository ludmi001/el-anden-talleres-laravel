@extends('layouts.app')
@section('titulo', 'Contacto')
@section('contenido')
<header class="encabezado">
    <h1>Contacto</h1>
    <p>Consultá los horarios de atención y ubicá el punto de referencia del centro.</p>
</header>

<div class="contacto-panel">
    <section class="tarjeta contacto-info" aria-labelledby="atencion">
        <h2 id="atencion">Horarios y consultas</h2>
        <dl class="datos">
            <div><dt>Horarios</dt><dd>{{ config('centro.horarios') }}</dd></div>
            <div><dt>Ubicación de referencia</dt><dd><a href="#ubicacion">{{ config('centro.direccion') }} · {{ config('centro.localidad') }}</a></dd></div>
            <div><dt>Teléfono</dt><dd><a href="{{ config('centro.telefono_url') }}">{{ config('centro.telefono') }}</a></dd></div>
        </dl>
        <a class="boton" href="{{ route('publico.talleres') }}">Ver talleres <span aria-hidden="true">↗</span></a>
    </section>

    <section class="tarjeta contacto-mapa" aria-labelledby="ubicacion">
        <div class="mapa-encabezado">
            <h2 id="ubicacion">Ubicación de referencia</h2>
        </div>
        <iframe src="{{ config('centro.mapa') }}" title="Teatro Colón en Google Maps" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        <a class="mapa-enlace" href="{{ config('centro.mapa_externo') }}">Abrir en Google Maps <span aria-hidden="true">↗</span></a>
    </section>
</div>
@endsection
