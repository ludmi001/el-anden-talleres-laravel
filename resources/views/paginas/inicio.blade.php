@extends('layouts.app')
@section('titulo', 'Inicio')
@section('contenido')
<section class="portada" aria-labelledby="titulo-inicio">
    <div class="presentacion">
        <p class="submarca">Centro cultural de música</p>
        <h1 id="titulo-inicio">El Telón <em>Rojo</em></h1>
        <p>Un espacio para aprender música, ensayar y tocar en grupo.</p>
        <a class="boton" href="{{ route('publico.talleres') }}">Ver talleres <span aria-hidden="true">↗</span></a>
    </div>
    <div class="portada-carrusel" data-carrusel role="region" aria-label="Fotos del escenario">
        <img class="portada-foto visible" src="{{ asset('img/portada-trio.webp') }}" width="2048" height="1365" alt="Trío de piano, contrabajo y batería bajo luces cálidas" fetchpriority="high">
        <img class="portada-foto" src="{{ asset('img/portada-sinfonica.webp') }}" width="1200" height="800" alt="Banda Sinfónica Nacional de Ciegos en el escenario" aria-hidden="true" decoding="async">
        <img class="portada-foto" src="{{ asset('img/portada-sinfonica-sala.webp') }}" width="1200" height="800" alt="Vista de la banda sinfónica desde el público" aria-hidden="true" decoding="async">
        <img class="portada-foto" src="{{ asset('img/portada-banda-completa.webp') }}" width="2048" height="1366" alt="Integrantes de una banda sinfónica con sus instrumentos" aria-hidden="true" decoding="async">
    </div>
</section>

<section class="contenedor intro inicio-panel" aria-labelledby="que-hacemos">
    <div>
        <h2 id="que-hacemos">Qué hacemos</h2>
        <p>Somos un centro cultural dedicado a la música. Damos talleres de cuerdas, canto, percusión, teclas y ensamble. Podés empezar de cero, retomar un instrumento o sumarte a una banda.</p>
        <p>En los encuentros practicamos técnica, armamos repertorios y ensayamos en grupo. En la cartelera podés consultar los horarios y anotarte al taller que elijas.</p>
    </div>
    <figure>
        <img src="{{ asset('img/sala-de-ensayo.webp') }}" width="1536" height="1024" alt="Sala de ensayo con piano, guitarras y batería" loading="lazy">
    </figure>
</section>

<section class="contenedor experiencias" aria-labelledby="talleres-realizados">
    <h2 id="talleres-realizados">Así se viven los talleres</h2>
    <div class="experiencias-grilla">
        <article class="tarjeta experiencia">
            <img src="{{ asset('img/taller-guitarra.webp') }}" width="678" height="452" alt="Participante tocando la guitarra acústica frente a un micrófono" loading="lazy">
            <div class="experiencia-texto">
                @php($tallerDestacado = $talleresDestacados->get('Guitarra inicial')?->first())
                <h3>
                    @if ($tallerDestacado)
                        <a class="experiencia-enlace" href="{{ route('publico.detalle', $tallerDestacado) }}">Guitarra inicial<span aria-hidden="true">↗</span></a>
                    @else
                        Guitarra inicial
                    @endif
                </h3>
                <p>Practicamos acordes y rasgueos, y cerramos el encuentro tocando una canción en grupo.</p>
            </div>
        </article>
        <article class="tarjeta experiencia">
            <img src="{{ asset('img/taller-piano.webp') }}" width="740" height="493" alt="Participante practicando con las dos manos en un piano" loading="lazy">
            <div class="experiencia-texto">
                @php($tallerDestacado = $talleresDestacados->get('Teclado inicial')?->first())
                <h3>
                    @if ($tallerDestacado)
                        <a class="experiencia-enlace" href="{{ route('publico.detalle', $tallerDestacado) }}">Teclado inicial<span aria-hidden="true">↗</span></a>
                    @else
                        Teclado inicial
                    @endif
                </h3>
                <p>Probamos melodías cortas y practicamos cómo acompañarlas con la mano izquierda.</p>
            </div>
        </article>
    </div>
</section>
<script src="{{ asset('js/portada.js') }}" defer></script>
@endsection
