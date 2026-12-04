<?php

namespace App\Http\Controllers;

use App\Http\Requests\InscripcionRequest;
use App\Models\Inscripcion;
use App\Models\Taller;
use App\Services\GestionTalleres;

class InscripcionController extends Controller
{
    public function index(Taller $taller)
    {
        $inscripciones = $taller->inscripciones()->latest()->orderByDesc('id')->get();

        return view('inscripciones.index', compact('taller', 'inscripciones'));
    }

    public function store(InscripcionRequest $request, Taller $taller, GestionTalleres $gestion)
    {
        $gestion->inscribir($taller, $request->validated());

        return to_route('publico.detalle', $taller)->with('estado', 'Ya estás inscripto en el taller.');
    }

    public function destroy(Inscripcion $inscripcion)
    {
        $taller = $inscripcion->taller_id;
        $inscripcion->delete();

        return to_route('inscripciones.index', $taller)->with('estado', 'La inscripción se canceló correctamente.');
    }
}
