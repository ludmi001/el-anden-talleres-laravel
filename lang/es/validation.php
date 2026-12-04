<?php

return [
    'required' => 'Completá el campo :attribute.',
    'string' => 'El campo :attribute tiene que ser texto.',
    'email' => 'Ingresá un email válido.',
    'integer' => 'Ingresá un número entero en :attribute.',
    'numeric' => 'Ingresá un número en :attribute.',
    'decimal' => 'Ingresá un precio con hasta dos decimales.',
    'between' => ['numeric' => 'El campo :attribute debe estar entre :min y :max.'],
    'max' => ['string' => 'El campo :attribute admite hasta :max caracteres.'],
    'exists' => 'Seleccioná un docente de la lista.',
    'in' => 'Seleccioná un día de la lista.',
    'date_format' => 'Revisá el formato de :attribute (:format).',
    'custom' => ['categoria' => ['in' => 'Seleccioná una categoría musical de la lista.']],
    'attributes' => [
        'nombre_alumno' => 'nombre y apellido',
        'docente_id' => 'docente',
        'categoria' => 'categoría',
        'descripcion' => 'descripción',
        'dia_semana' => 'día de la semana',
        'hora_inicio' => 'hora de inicio',
        'fecha_inicio' => 'fecha de inicio',
        'duracion_minutos' => 'duración',
        'telefono' => 'teléfono',
    ],
];
