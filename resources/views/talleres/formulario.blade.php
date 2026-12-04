@extends('layouts.app')
@section('titulo', $taller->exists ? 'Editar taller' : 'Nuevo taller')
@section('navegacion')
<a class="boton-volver" href="{{ route('talleres.index') }}"><span aria-hidden="true">←</span> Volver a gestión</a>
@endsection
@section('contenido')
<header class="encabezado"><h1>{{ $taller->exists ? 'Editar taller' : 'Nuevo taller' }}</h1></header>
<form class="tarjeta editor gestion-editor" method="post" action="{{ $taller->exists ? route('talleres.update', $taller) : route('talleres.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($taller->exists)
        @method('PUT')
    @endif
    <div class="campos">
        @foreach ([
            'nombre' => ['Nombre', 'text', $taller->nombre],
            'categoria' => ['Categoría', 'select', $taller->categoria],
            'descripcion' => ['Descripción (opcional)', 'textarea', $taller->descripcion],
            'docente_id' => ['Docente', 'select', $taller->docente_id],
            'dia_semana' => ['Día de la semana', 'select', $taller->dia_semana],
            'hora_inicio' => ['Hora de inicio', 'time', substr($taller->hora_inicio ?? '', 0, 5)],
            'fecha_inicio' => ['Fecha de inicio', 'date', $taller->fecha_inicio?->format('Y-m-d')],
            'duracion_minutos' => ['Duración (minutos)', 'number', $taller->duracion_minutos],
            'cupo' => ['Cupo', 'number', $taller->cupo],
            'precio' => ['Precio ($)', 'number', $taller->precio],
        ] as $campo => [$etiqueta, $tipo, $actual])
            @php($valor = old($campo, $actual))
            <div @class(['campo', 'ancho' => $tipo === 'textarea'])>
                <label for="{{ $campo }}">{{ $etiqueta }}</label>
                @if ($tipo === 'textarea')
                    <textarea id="{{ $campo }}" name="{{ $campo }}" rows="3" @error($campo) aria-invalid="true" aria-describedby="{{ $campo }}-error" @enderror>{{ $valor }}</textarea>
                @elseif ($tipo === 'select')
                    <select id="{{ $campo }}" name="{{ $campo }}" @error($campo) aria-invalid="true" aria-describedby="{{ $campo }}-error" @enderror>
                        <option value="">Seleccioná una opción</option>
                        @if ($campo === 'docente_id')
                            @foreach ($docentes as $docente)
                                <option value="{{ $docente->id }}" @selected((string) $valor === (string) $docente->id)>{{ $docente->nombre }} · {{ $docente->especialidad }}</option>
                            @endforeach
                        @else
                            @foreach (($campo === 'categoria' ? $categorias : $dias) as $opcion)
                                <option value="{{ $opcion }}" @selected($valor === $opcion)>{{ $opcion }}</option>
                            @endforeach
                        @endif
                    </select>
                @else
                    <input id="{{ $campo }}" type="{{ $tipo }}" name="{{ $campo }}" value="{{ $valor }}" @if ($campo === 'precio') step="0.01" @endif @error($campo) aria-invalid="true" aria-describedby="{{ $campo }}-error" @enderror>
                @endif
                @error($campo)
                    <span id="{{ $campo }}-error" class="campo-error">{{ $message }}</span>
                @enderror
            </div>
        @endforeach
    </div>
    <div class="campo taller-subida">
        <label for="foto">{{ $taller->foto_path ? 'Reemplazar foto' : 'Foto del taller' }} (opcional)</label>
        <p id="foto-ayuda">JPG, PNG o WebP de hasta 2 MB.</p>
        <img data-vista-foto class="gestion-vista-foto" alt="Vista previa de la foto del taller" @if ($taller->fotoUrl()) src="{{ $taller->fotoUrl() }}" @else hidden @endif>
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" data-foto-taller aria-describedby="foto-ayuda @error('foto') foto-error @enderror" @error('foto') aria-invalid="true" @enderror>
        @error('foto')
            <span id="foto-error" class="campo-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="gestion-editor-pie">
        <button class="boton" type="submit">Guardar taller</button>
        <a class="gestion-accion" href="{{ route('talleres.index') }}">Cancelar</a>
    </div>
</form>
@endsection
