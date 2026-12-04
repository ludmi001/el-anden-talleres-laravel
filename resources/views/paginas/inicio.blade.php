@extends('layouts.app')
@section('titulo', 'Inicio')
@section('contenido')
<section class="portada">
    <div class="presentacion">
        <p class="etiqueta">Centro cultural de música · Chacarita</p>
        <h1>El Andén<span>.</span></h1>
        <p>Un espacio de barrio para aprender música y tocar en grupo.</p>
        <a class="boton" href="{{ route('publico.talleres') }}">Ver talleres <span aria-hidden="true">↗</span></a>
    </div>
    <div class="afiche" aria-hidden="true">
        <div class="figura trastes"></div><div class="figura disco"></div>
        <div class="figura bloque"></div><div class="figura grilla"></div>
    </div>
</section>
<section class="intro">
    <h2>Tocamos en comunidad</h2>
    <p>En El Andén hay talleres de guitarra, canto, percusión, teclas y ensamble. Podés empezar de cero, retomar un instrumento o sumarte a una banda. Elegí un taller y anotate desde la página.</p>
</section>
@endsection
