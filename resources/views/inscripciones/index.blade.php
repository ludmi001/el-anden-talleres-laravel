@extends('layouts.app')
@section('titulo', 'Inscriptos')
@section('navegacion')
<a class="boton-volver" href="{{ route('talleres.index') }}"><span aria-hidden="true">←</span> Volver a gestión</a>
@endsection
@section('contenido')
<header class="encabezado gestion-encabezado">
    <h1>Inscriptos</h1>
    <p>{{ $taller->nombre }} · {{ $inscripciones->count() }}/{{ $taller->cupo }}</p>
</header>
<div class="tabla gestion-tabla gestion-inscripciones">
    <table aria-label="Inscriptos en {{ $taller->nombre }}">
        <thead>
            <tr><th scope="col">Alumno</th><th scope="col">Email</th><th scope="col">Teléfono</th><th scope="col">Fecha de inscripción</th><th scope="col">Acciones</th></tr>
        </thead>
        <tbody>
            @forelse ($inscripciones as $inscripcion)
                <tr>
                    <th scope="row">{{ $inscripcion->nombre_alumno }}</th>
                    <td><span class="gestion-etiqueta" aria-hidden="true">Email</span>{{ $inscripcion->email }}</td>
                    <td><span class="gestion-etiqueta" aria-hidden="true">Teléfono</span>{{ $inscripcion->telefono ?? '—' }}</td>
                    <td><span class="gestion-etiqueta" aria-hidden="true">Fecha de inscripción</span>{{ $inscripcion->created_at->format('d/m/Y H:i') }}</td>
                    <td class="gestion-acciones-celda">
                        <form method="post" action="{{ route('inscripciones.destroy', $inscripcion) }}">
                            @csrf
                            @method('DELETE')
                            <button class="gestion-accion gestion-peligro" type="submit">Cancelar inscripción</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Todavía no hay inscripciones para este taller.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
