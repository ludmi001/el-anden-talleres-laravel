<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TallerRequest;
use App\Models\Taller;
use App\Services\GestionTalleres;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class TallerController extends Controller
{
    public function index(): JsonResponse
    {
        $talleres = Taller::with('docente')->withCount('inscripciones')->orderBy('id')->get();

        return response()->json($talleres->map(fn (Taller $taller) => $this->datos($taller)));
    }

    public function show(Taller $taller): JsonResponse
    {
        $taller->load('docente')->loadCount('inscripciones');

        return response()->json($this->datos($taller));
    }

    public function store(TallerRequest $request): JsonResponse
    {
        $taller = Taller::create($request->validated())->load('docente')->loadCount('inscripciones');

        return response()->json($this->datos($taller), 201);
    }

    public function update(TallerRequest $request, Taller $taller, GestionTalleres $gestion): JsonResponse
    {
        $actualizado = $gestion->actualizar($taller, $request->validated())->load('docente')->loadCount('inscripciones');

        return response()->json($this->datos($actualizado));
    }

    public function destroy(Taller $taller, GestionTalleres $gestion): Response|JsonResponse
    {
        if (! $gestion->eliminar($taller)) {
            return response()->json(['message' => 'No se puede eliminar un taller que tiene inscripciones.'], 409);
        }

        return response()->noContent();
    }

    private function datos(Taller $taller): array
    {
        return [...$taller->toArray(), 'cupos_disponibles' => $taller->cuposDisponibles()];
    }
}
