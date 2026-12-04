@extends('layouts.app')
@section('titulo', 'Gestión de talleres')
@section('contenido')
<header class="encabezado acciones gestion-encabezado">
    <h1>Gestión de talleres</h1>
    <a class="boton" href="{{ route('talleres.create') }}">+ Nuevo taller</a>
</header>
<div class="tabla gestion-tabla">
    <table aria-label="Talleres y cupos">
        <thead>
            <tr><th scope="col">Taller</th><th scope="col">Docente</th><th scope="col">Inscriptos / cupo</th><th scope="col">Acciones</th></tr>
        </thead>
        <tbody>
            @forelse ($talleres as $taller)
                @php($completo = $taller->cuposDisponibles() <= 0)
                <tr>
                    <th scope="row">
                        <a class="gestion-nombre" href="{{ route('publico.detalle', $taller) }}">{{ $taller->nombre }}</a>
                        <span class="gestion-secundario">{{ $taller->categoria }} · {{ $taller->dia_semana }} {{ substr($taller->hora_inicio, 0, 5) }} h</span>
                    </th>
                    <td>
                        <span class="gestion-etiqueta" aria-hidden="true">Docente</span>
                        {{ $taller->docente->nombre }}
                    </td>
                    <td class="gestion-ocupacion">
                        <span class="gestion-etiqueta" aria-hidden="true">Inscriptos / cupo</span>
                        <div class="gestion-cupos">
                            <strong>{{ $taller->inscripciones_count }}/{{ $taller->cupo }}</strong>
                            @if ($completo)
                                <span class="gestion-completo">Completo</span>
                            @endif
                        </div>
                        <progress @class(['gestion-progreso', 'completo' => $completo]) aria-label="Ocupación de {{ $taller->nombre }}" value="{{ $taller->inscripciones_count }}" max="{{ $taller->cupo }}"></progress>
                    </td>
                    <td class="gestion-acciones-celda">
                        <div class="opciones gestion-opciones">
                            <a class="gestion-accion" href="{{ route('inscripciones.index', $taller) }}">Inscriptos</a>
                            <a class="gestion-accion" href="{{ route('talleres.edit', $taller) }}">Editar</a>
                            <form method="post" action="{{ route('talleres.destroy', $taller) }}">
                                @csrf
                                @method('DELETE')
                                <button class="gestion-accion gestion-peligro" type="submit">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Todavía no hay talleres cargados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
