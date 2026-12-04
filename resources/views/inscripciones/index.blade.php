@extends('layouts.app')
@section('titulo', 'Inscriptos')
@section('contenido')
<a class="volver" href="{{ route('talleres.index') }}">← Volver a gestión</a>
<header class="encabezado">
    <h1>Inscriptos</h1>
    <p>{{ $taller->nombre }} · {{ $inscripciones->count() }}/{{ $taller->cupo }}</p>
</header>
<div class="tabla">
    <table>
        <thead><tr><th>Alumno</th><th>Email</th><th>Teléfono</th><th>Fecha de inscripción</th><th>Acciones</th></tr></thead>
        <tbody>
            @forelse ($inscripciones as $inscripcion)
                <tr>
                    <th scope="row">{{ $inscripcion->nombre_alumno }}</th>
                    <td>{{ $inscripcion->email }}</td>
                    <td>{{ $inscripcion->telefono ?? '—' }}</td>
                    <td>{{ $inscripcion->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <form method="post" action="{{ route('inscripciones.destroy', $inscripcion) }}">
                            @csrf
                            @method('DELETE')
                            <button class="peligro" type="submit">Cancelar inscripción</button>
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
