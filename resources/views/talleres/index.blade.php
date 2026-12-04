@extends('layouts.app')
@section('titulo', 'Gestión de talleres')
@section('contenido')
<header class="encabezado acciones">
    <h1>Gestión de talleres</h1>
    <a class="boton" href="{{ route('talleres.create') }}">+ Nuevo taller</a>
</header>
<div class="tabla">
    <table>
        <thead><tr><th>Taller</th><th>Docente</th><th>Inscriptos / cupo</th><th>Acciones</th></tr></thead>
        <tbody>
            @forelse ($talleres as $taller)
                <tr>
                    <th scope="row"><a href="{{ route('publico.detalle', $taller) }}">{{ $taller->nombre }}</a></th>
                    <td>{{ $taller->docente->nombre }}</td>
                    <td><span @class(['completo' => $taller->cuposDisponibles() === 0])>{{ $taller->inscripciones_count }}/{{ $taller->cupo }}</span></td>
                    <td><div class="opciones">
                        <a href="{{ route('inscripciones.index', $taller) }}">Inscriptos</a>
                        <a href="{{ route('talleres.edit', $taller) }}">Editar</a>
                        <form method="post" action="{{ route('talleres.destroy', $taller) }}">
                            @csrf
                            @method('DELETE')
                            <button class="peligro" type="submit">Eliminar</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="4">Todavía no hay talleres cargados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
