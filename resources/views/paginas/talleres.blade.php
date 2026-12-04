@extends('layouts.app')
@section('titulo', 'Talleres')
@section('contenido')
<header class="encabezado">
    <h1>Talleres</h1>
    <p>Encontrá tu próximo taller de música y consultá los horarios y los cupos.</p>
</header>
<form class="filtro" method="get" action="{{ route('publico.talleres') }}">
    <label for="categoria">Categoría</label>
    <select name="categoria" id="categoria">
        <option value="">Todas las categorías</option>
        @foreach ($categorias as $opcion)
            <option value="{{ $opcion }}" @selected($categoria === $opcion)>{{ $opcion }}</option>
        @endforeach
    </select>
    <button class="boton" type="submit">Filtrar</button>
    @if ($categoria !== '')
        <a href="{{ route('publico.talleres') }}">Quitar filtro</a>
    @endif
</form>
<div class="tarjetas">
    @forelse ($talleres as $taller)
        <article class="tarjeta taller">
            <p class="etiqueta">{{ $taller->categoria }}</p>
            <h2><a href="{{ route('publico.detalle', $taller) }}">{{ $taller->nombre }}</a></h2>
            <p>{{ $taller->docente->nombre }}<br>{{ $taller->dia_semana }} · {{ substr($taller->hora_inicio, 0, 5) }} h</p>
            <p class="resumen"><strong>$ {{ number_format($taller->precio, 2, ',', '.') }}</strong><span @class(['completo' => $taller->cuposDisponibles() <= 0])>{{ $taller->cuposDisponibles() > 0 ? $taller->cuposDisponibles().' cupos libres' : 'Completo' }}</span></p>
            <a class="enlace" href="{{ route('publico.detalle', $taller) }}">Ver taller ↗</a>
        </article>
    @empty
        <p>No encontramos talleres para esa categoría.</p>
    @endforelse
</div>
@endsection
