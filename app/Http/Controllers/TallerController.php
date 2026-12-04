<?php

namespace App\Http\Controllers;

use App\Http\Requests\TallerRequest;
use App\Models\Docente;
use App\Models\Taller;
use App\Services\GestionTalleres;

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

    public function store(TallerRequest $request)
    {
        Taller::create($request->validated());

        return to_route('talleres.index')->with('estado', 'El taller se creó correctamente.');
    }

    public function edit(Taller $taller)
    {
        return $this->formulario($taller);
    }

    public function update(TallerRequest $request, Taller $taller, GestionTalleres $gestion)
    {
        $gestion->actualizar($taller, $request->validated());

        return to_route('talleres.index')->with('estado', 'Guardamos los cambios del taller.');
    }

    public function destroy(Taller $taller, GestionTalleres $gestion)
    {
        if (! $gestion->eliminar($taller)) {
            return to_route('talleres.index')->with('fallo', 'No se puede eliminar un taller que tiene inscripciones.');
        }

        return to_route('talleres.index')->with('estado', 'El taller se eliminó correctamente.');
    }

    private function formulario(Taller $taller)
    {
        $docentes = Docente::orderBy('nombre')->get();
        $dias = TallerRequest::DIAS;
        $categorias = Taller::CATEGORIAS;

        return view('talleres.formulario', compact('taller', 'docentes', 'dias', 'categorias'));
    }
}
