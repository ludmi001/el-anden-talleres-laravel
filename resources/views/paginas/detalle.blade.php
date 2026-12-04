@extends('layouts.app')
@section('titulo', $taller->nombre)
@section('navegacion')
<a class="boton-volver" href="{{ route('publico.talleres') }}"><span aria-hidden="true">←</span> Volver a talleres</a>
@endsection
@section('contenido')
<header class="encabezado">
    <p class="etiqueta">{{ $taller->categoria }}</p>
    <h1>{{ $taller->nombre }}</h1>
    @if ($taller->descripcion)
        <p>{{ $taller->descripcion }}</p>
    @endif
</header>
<div class="columnas">
    <section class="tarjeta">
        @if ($taller->fotoUrl())
            <img class="detalle-foto" src="{{ $taller->fotoUrl() }}" alt="">
        @endif
        <h2>Datos del taller</h2>
        <dl class="datos">
            <div><dt>Docente</dt><dd>{{ $taller->docente->nombre }} · {{ $taller->docente->especialidad }}</dd></div>
            <div><dt>Día y horario</dt><dd>{{ $taller->dia_semana }} · {{ substr($taller->hora_inicio, 0, 5) }} h</dd></div>
            <div><dt>Duración</dt><dd>{{ $taller->duracion_minutos }} minutos</dd></div>
            <div><dt>Fecha de inicio</dt><dd>{{ $taller->fecha_inicio->format('d/m/Y') }}</dd></div>
            <div><dt>Precio</dt><dd>$ {{ number_format($taller->precio, 2, ',', '.') }}</dd></div>
            <div><dt>Cupos disponibles</dt><dd>{{ $taller->cuposDisponibles() }} de {{ $taller->cupo }}</dd></div>
        </dl>
    </section>
    <section class="tarjeta">
        <h2>Inscripción</h2>
        @if ($taller->cuposDisponibles() === 0 && ! $errors->has('cupo'))
            <p class="completo">Taller completo</p>
        @endif
        @error('cupo')
            <p class="aviso error" role="alert">{{ $message }}</p>
        @enderror
        <form method="post" action="{{ route('inscripciones.store', $taller) }}" novalidate>
            @csrf
            @foreach (['nombre_alumno' => ['Nombre y apellido', 'text', 'name'], 'email' => ['Email', 'email', 'email'], 'telefono' => ['Teléfono (opcional)', 'tel', 'tel']] as $campo => [$etiqueta, $tipo, $autocompletar])
                <div class="campo">
                    <label for="{{ $campo }}">{{ $etiqueta }}</label>
                    <input id="{{ $campo }}" name="{{ $campo }}" type="{{ $tipo }}" autocomplete="{{ $autocompletar }}" value="{{ old($campo) }}" @error($campo) aria-invalid="true" aria-describedby="{{ $campo }}-error" @enderror>
                    @error($campo)
                        <span id="{{ $campo }}-error" class="campo-error">{{ $message }}</span>
                    @enderror
                </div>
            @endforeach
            <button class="boton" type="submit">Inscribirme</button>
        </form>
    </section>
</div>
@endsection
