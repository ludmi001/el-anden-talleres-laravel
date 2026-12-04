@extends('layouts.app')
@section('titulo', 'Talleres')
@section('contenido')
<header class="encabezado">
    <h1>Talleres</h1>
    <p>Encontrá tu próximo taller de música y consultá los horarios y los cupos.</p>
</header>
<form class="filtro filtro-talleres" method="get" action="{{ route('publico.talleres') }}" aria-label="Filtrar talleres">
    <div class="filtro-campo">
        <label for="categoria">Categoría</label>
        <select name="categoria" id="categoria" onchange="this.form.requestSubmit()">
            <option value="">Todas las categorías</option>
            @foreach ($categorias as $opcion)
                <option value="{{ $opcion }}" @selected($categoria === $opcion)>{{ $opcion }}</option>
            @endforeach
        </select>
    </div>
    <div class="filtro-campo filtro-nombre">
        <label for="nombre">Nombre del taller</label>
        <input type="search" name="nombre" id="nombre" value="{{ $nombre }}" placeholder="Ej. guitarra">
    </div>
    <button class="boton" type="submit">Buscar</button>
</form>
<div class="tarjetas">
    @forelse ($talleres as $taller)
        @php($cupos = $taller->cuposDisponibles())
        <article class="tarjeta taller">
            <div class="taller-foto">
                <img src="{{ $taller->fotoUrl() ?? asset($fotosTalleres[$taller->nombre] ?? $fotosCategorias[$taller->categoria] ?? 'img/escenario.webp') }}" alt="" loading="lazy">
                <span @class(['taller-cupos', 'completo' => $cupos <= 0])>{{ $cupos > 0 ? $cupos.' '.($cupos === 1 ? 'cupo libre' : 'cupos libres') : 'Completo' }}</span>
            </div>
            <div class="taller-contenido">
                <p class="etiqueta">{{ $taller->categoria }}</p>
                <h2>{{ $taller->nombre }}</h2>
                <p class="taller-docente">{{ $taller->docente->nombre }}</p>
                <p class="taller-horario">{{ $taller->dia_semana }} · {{ substr($taller->hora_inicio, 0, 5) }} h</p>
                <div class="resumen">
                    <strong>$ {{ number_format($taller->precio, 2, ',', '.') }}</strong>
                    <a class="taller-enlace" href="{{ route('publico.detalle', $taller) }}" aria-label="Ver taller {{ $taller->nombre }}">Ver taller <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </article>
    @empty
        <p>No encontramos talleres con esos filtros.</p>
    @endforelse
</div>
@endsection
