<?php

namespace App\Services;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GestionTalleres
{
    public function actualizar(Taller $taller, array $datos): Taller
    {
        return DB::transaction(function () use ($taller, $datos): Taller {
            $actual = Taller::lockForUpdate()->findOrFail($taller->id);
            if ($datos['cupo'] < $actual->inscripciones()->count()) {
                throw ValidationException::withMessages(['cupo' => 'El cupo no puede ser menor que la cantidad de inscriptos.']);
            }

            $actual->update($datos);

            return $actual;
        }, 5);
    }

    public function eliminar(Taller $taller): bool
    {
        return DB::transaction(function () use ($taller): bool {
            $actual = Taller::lockForUpdate()->findOrFail($taller->id);
            if ($actual->inscripciones()->exists()) {
                return false;
            }

            return $actual->delete();
        }, 5);
    }

    public function inscribir(Taller $taller, array $datos): Inscripcion
    {
        return DB::transaction(function () use ($taller, $datos): Inscripcion {
            $actual = Taller::lockForUpdate()->findOrFail($taller->id);
            if ($actual->inscripciones()->where('email', $datos['email'])->exists()) {
                throw ValidationException::withMessages(['email' => 'Ese email ya está inscripto en este taller.']);
            }

            if ($actual->cuposDisponibles() === 0) {
                throw ValidationException::withMessages(['cupo' => 'Este taller está completo. No quedan cupos disponibles.']);
            }

            return $actual->inscripciones()->create($datos);
        }, 5);
    }
}
