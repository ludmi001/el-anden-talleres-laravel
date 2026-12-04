<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InscripcionRequest;
use App\Models\Taller;
use App\Services\GestionTalleres;
use Illuminate\Http\JsonResponse;

class InscripcionController extends Controller
{
    public function store(InscripcionRequest $request, Taller $taller, GestionTalleres $gestion): JsonResponse
    {
        $inscripcion = $gestion->inscribir($taller, $request->validated());

        return response()->json($inscripcion, 201);
    }
}
