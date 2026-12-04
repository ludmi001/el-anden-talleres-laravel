@extends('layouts.app')
@section('titulo', 'Inicio')
@section('contenido')
<section class="portada">
    <div class="presentacion">
        <p class="etiqueta">Centro cultural · Chacarita</p>
        <h1>El Andén<span>.</span></h1>
        <p>Un espacio de barrio para aprender, crear y encontrarnos.</p>
        <a class="boton" href="{{ route('publico.talleres') }}">Ver talleres <span aria-hidden="true">↗</span></a>
    </div>
    <div class="afiche" aria-hidden="true">
        <div class="figura arco"></div><div class="figura disco"></div>
        <div class="figura bloque"></div><div class="figura grilla"></div>
    </div>
</section>
<section class="intro">
    <h2>Aprendemos en comunidad</h2>
    <p>En El Andén hay talleres de cerámica, fotografía, dibujo, música y teatro. Podés empezar de cero o seguir practicando lo que ya sabés. Elegí un taller y anotate desde la página.</p>
</section>
@endsection
