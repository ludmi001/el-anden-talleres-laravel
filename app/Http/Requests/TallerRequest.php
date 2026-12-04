<?php

namespace App\Http\Requests;

use App\Models\Taller;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TallerRequest extends FormRequest
{
    public const DIAS = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

    public function rules(): array
    {
        return [
            'docente_id' => ['required', 'integer', 'exists:docentes,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:5000'],
            'categoria' => ['required', Rule::in(Taller::CATEGORIAS)],
            'dia_semana' => ['required', Rule::in(self::DIAS)],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'duracion_minutos' => ['required', 'integer', 'between:30,240'],
            'cupo' => ['required', 'integer', 'between:1,30'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'between:0,99999999.99'],
            'fecha_inicio' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
