<?php

namespace App\Http\Controllers;

use App\Http\Requests\TallerConFotoRequest;
use App\Http\Requests\TallerRequest;
use App\Models\Docente;
use App\Models\Taller;
use App\Services\GestionTalleres;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class TallerController extends Controller
{
    public function index()
    {
        $talleres = Taller::with('docente')->withCount('inscripciones')->orderBy('id')->get();

        return view('talleres.index', compact('talleres'));
    }

    public function create()
    {
        return $this->formulario(new Taller);
    }

    public function store(TallerConFotoRequest $request)
    {
        $this->guardarConFoto($request, fn (array $datos) => Taller::create($datos));

        return to_route('talleres.index')->with('estado', 'El taller se creó correctamente.');
    }

    public function edit(Taller $taller)
    {
        return $this->formulario($taller);
    }

    public function update(TallerConFotoRequest $request, Taller $taller, GestionTalleres $gestion)
    {
        $this->guardarConFoto($request, fn (array $datos) => $gestion->actualizar($taller, $datos));

        return to_route('talleres.index')->with('estado', 'Guardamos los cambios del taller.');
    }

    public function destroy(Taller $taller, GestionTalleres $gestion)
    {
        if (! $gestion->eliminar($taller)) {
            return to_route('talleres.index')->with('fallo', 'No se puede eliminar un taller que tiene inscripciones.');
        }

        return to_route('talleres.index')->with('estado', 'El taller se eliminó correctamente.');
    }

    private function guardarConFoto(TallerConFotoRequest $request, callable $guardar): void
    {
        $datos = $request->safe()->except('foto');
        $archivo = $request->file('foto');

        if (! $archivo) {
            $guardar($datos);

            return;
        }

        $ruta = $archivo->store('fotos-talleres', 'local');
        if (! $ruta) {
            throw ValidationException::withMessages(['foto' => 'No se pudo guardar la foto. Volvé a intentarlo.']);
        }

        try {
            $guardar([...$datos, 'foto_path' => $ruta]);
        } catch (Throwable $error) {
            Storage::disk('local')->delete($ruta);

            throw $error;
        }
    }

    private function formulario(Taller $taller)
    {
        $docentes = Docente::orderBy('nombre')->get();
        $dias = TallerRequest::DIAS;
        $categorias = Taller::CATEGORIAS;

        return view('talleres.formulario', compact('taller', 'docentes', 'dias', 'categorias'));
    }
}
